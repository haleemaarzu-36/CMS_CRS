<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentWaitlist;
use App\Models\AvailabilitySlot;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Specialization;
use App\Models\Treatment;
use App\Services\CrmSyncService;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AppointmentBookingController extends Controller
{
    protected CrmSyncService $crmSyncService;
    protected WhatsAppService $whatsAppService;

    public function __construct(CrmSyncService $crmSyncService, WhatsAppService $whatsAppService)
    {
        $this->crmSyncService = $crmSyncService;
        $this->whatsAppService = $whatsAppService;
    }

    /**
     * Display the Appointment Booking Engine (Requires Patient Authentication)
     */
    public function index(Request $request): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        // Enforce mandatory patient login
        if (!Auth::guard('patient')->check()) {
            \Illuminate\Support\Facades\Session::put('patient_auth_redirect', $request->fullUrl());
            return redirect()->route('patient.login', ['redirect' => 'book-appointment'])
                ->with('info', __('messages.login_required_to_book'));
        }

        $branches = Branch::where('is_active', true)->get();
        $doctors = Doctor::where('is_available', true)->with(['branch', 'specializations'])->get();
        $specializations = Specialization::where('is_active', true)->get();
        $treatments = Treatment::where('is_active', true)->get();

        $selectedDoctorId = $request->query('doctor_id');
        $selectedBranchId = $request->query('branch_id');
        $selectedTreatmentId = $request->query('treatment_id');
        $selectedDate = $request->query('date', Carbon::today()->format('Y-m-d'));

        // Patient is authenticated
        $currentPatient = Auth::guard('patient')->user();

        return view('public.booking.index', compact(
            'branches',
            'doctors',
            'specializations',
            'treatments',
            'selectedDoctorId',
            'selectedBranchId',
            'selectedTreatmentId',
            'selectedDate',
            'currentPatient'
        ));
    }

    /**
     * AJAX Endpoint: Get Available Slots for a Doctor on a Date
     */
    public function getAvailableSlots(Request $request, int $doctorId): JsonResponse
    {
        $date = $request->query('date', Carbon::today()->format('Y-m-d'));
        $doctor = Doctor::find($doctorId);

        if (!$doctor) {
            return response()->json(['success' => false, 'message' => 'Doctor not found'], 404);
        }

        // Query available slots
        $slots = AvailabilitySlot::where('doctor_id', $doctorId)
            ->where('slot_date', $date)
            ->where('is_booked', false)
            ->where('status', 'available')
            ->orderBy('start_time')
            ->get()
            ->map(function ($slot) {
                return [
                    'id' => $slot->id,
                    'start_time' => $slot->start_time,
                    'end_time' => $slot->end_time,
                    'formatted_time' => Carbon::parse($slot->start_time)->format('h:i A') . ' - ' . Carbon::parse($slot->end_time)->format('h:i A'),
                    'is_emergency' => $slot->is_emergency,
                ];
            });

        // If no slots exist in database yet for this doctor on this date, let's sync from CRM or generate standard slots
        if ($slots->isEmpty()) {
            $this->crmSyncService->syncDoctorScheduleFromCrm($doctor, $date, $date);

            $slots = AvailabilitySlot::where('doctor_id', $doctorId)
                ->where('slot_date', $date)
                ->where('is_booked', false)
                ->where('status', 'available')
                ->orderBy('start_time')
                ->get()
                ->map(function ($slot) {
                    return [
                        'id' => $slot->id,
                        'start_time' => $slot->start_time,
                        'end_time' => $slot->end_time,
                        'formatted_time' => Carbon::parse($slot->start_time)->format('h:i A') . ' - ' . Carbon::parse($slot->end_time)->format('h:i A'),
                        'is_emergency' => $slot->is_emergency,
                    ];
                });
        }

        return response()->json([
            'success' => true,
            'doctor' => [
                'id' => $doctor->id,
                'name' => $doctor->name,
                'fee' => $doctor->consultation_fee,
                'branch_id' => $doctor->branch_id,
            ],
            'date' => $date,
            'slots' => $slots,
        ]);
    }

    /**
     * Process and Confirm Appointment Booking
     */
    public function store(Request $request)
    {
        if (!Auth::guard('patient')->check()) {
            return redirect()->route('patient.login', ['redirect' => 'book-appointment'])
                ->with('error', __('messages.login_required_to_book'));
        }

        $patient = Auth::guard('patient')->user();

        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'doctor_id' => 'required|exists:doctors,id',
            'treatment_id' => 'nullable|exists:treatments,id',
            'slot_date' => 'required|date',
            'slot_time' => 'required',
            'patient_name' => 'required|string|max:255',
            'patient_phone' => 'nullable|string|max:30',
            'patient_email' => 'nullable|email|max:255',
            'patient_notes' => 'nullable|string|max:1000',
            'payment_method' => 'required|in:clinic_counter,card_online,apple_pay',
        ]);

        $doctor = Doctor::findOrFail($validated['doctor_id']);
        $appointmentDateTime = Carbon::parse($validated['slot_date'] . ' ' . $validated['slot_time']);

        DB::beginTransaction();
        try {
            // Update patient name or email if provided
            if ($validated['patient_name'] && $patient->name !== $validated['patient_name']) {
                $patient->update(['name' => $validated['patient_name']]);
            }
            if (!empty($validated['patient_email']) && $patient->email !== $validated['patient_email']) {
                $patient->update(['email' => $validated['patient_email']]);
            }

            // Sync patient to CRM
            $this->crmSyncService->pushPatientToCrm($patient);

            // 2. Generate unique appointment number
            $appointmentNumber = 'APT-' . date('Ymd') . '-' . strtoupper(Str::random(5));

            $consultationFee = $doctor->consultation_fee;
            $paymentStatus = in_array($validated['payment_method'], ['card_online', 'apple_pay']) ? 'paid' : 'unpaid';

            // 3. Create appointment
            $appointment = Appointment::create([
                'appointment_number' => $appointmentNumber,
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'branch_id' => $validated['branch_id'],
                'treatment_id' => $validated['treatment_id'] ?? null,
                'appointment_datetime' => $appointmentDateTime,
                'duration_minutes' => 30,
                'status' => 'confirmed',
                'consultation_fee' => $consultationFee,
                'payment_status' => $paymentStatus,
                'payment_method' => $validated['payment_method'],
                'patient_notes' => $validated['patient_notes'] ?? null,
            ]);

            // 4. Mark availability slot as booked
            AvailabilitySlot::where('doctor_id', $doctor->id)
                ->where('slot_date', $validated['slot_date'])
                ->where('start_time', $validated['slot_time'])
                ->update(['is_booked' => true, 'status' => 'booked']);

            // 5. Generate Invoice
            $invoiceNumber = 'INV-' . date('Y') . '-' . str_pad((string) rand(1000, 99999), 5, '0', STR_PAD_LEFT);
            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'patient_id' => $patient->id,
                'appointment_id' => $appointment->id,
                'invoice_date' => Carbon::today(),
                'subtotal' => $consultationFee,
                'tax' => round($consultationFee * 0.05, 2), // 5% VAT
                'discount' => 0.00,
                'total_amount' => round($consultationFee * 1.05, 2),
                'status' => $paymentStatus === 'paid' ? 'paid' : 'unpaid',
                'payment_method' => $validated['payment_method'],
                'paid_at' => $paymentStatus === 'paid' ? now() : null,
                'items_summary' => "Medical Consultation with Dr. {$doctor->name_en}",
            ]);

            if ($paymentStatus === 'paid') {
                Payment::create([
                    'invoice_id' => $invoice->id,
                    'patient_id' => $patient->id,
                    'payment_reference' => 'PAY-' . strtoupper(Str::random(10)),
                    'amount' => $invoice->total_amount,
                    'payment_gateway' => 'online_simulator',
                    'payment_method' => $validated['payment_method'],
                    'status' => 'success',
                ]);
            }

            DB::commit();

            // 6. Push to CRM (Single Source of Truth)
            $this->crmSyncService->pushAppointmentToCrm($appointment);

            // 7. Send WhatsApp confirmation via Wati
            $this->whatsAppService->sendAppointmentConfirmation($appointment);

            // Automatically log in patient if not logged in
            if (!Auth::guard('patient')->check()) {
                Auth::guard('patient')->login($patient);
            }

            return redirect()->route('booking.confirmation', ['appointmentNumber' => $appointment->appointment_number])
                ->with('success', __('messages.appointment_booked_success'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error booking appointment: ' . $e->getMessage());
        }
    }

    /**
     * Display Booking Confirmation Page
     */
    public function confirmation(string $appointmentNumber): View
    {
        $appointment = Appointment::where('appointment_number', $appointmentNumber)
            ->with(['doctor', 'branch', 'patient', 'treatment', 'invoice'])
            ->firstOrFail();

        return view('public.booking.confirmation', compact('appointment'));
    }

    /**
     * Submit Waitlist Request when slots are full
     */
    public function joinWaitlist(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'branch_id' => 'required|exists:branches,id',
            'preferred_date' => 'required|date',
            'preferred_time_slot' => 'nullable|string',
            'patient_name' => 'required|string|max:255',
            'patient_phone' => 'required|string|max:30',
            'notes' => 'nullable|string',
        ]);

        $patient = Patient::firstOrCreate(
            ['phone' => $validated['patient_phone']],
            ['name' => $validated['patient_name']]
        );

        $waitlist = AppointmentWaitlist::create([
            'patient_id' => $patient->id,
            'doctor_id' => $validated['doctor_id'],
            'branch_id' => $validated['branch_id'],
            'preferred_date' => $validated['preferred_date'],
            'preferred_time_slot' => $validated['preferred_time_slot'] ?? 'any',
            'notes' => $validated['notes'] ?? null,
            'status' => 'waiting',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'You have been placed on the priority waitlist. We will notify you immediately via WhatsApp once a slot opens!',
            'waitlist_id' => $waitlist->id,
        ]);
    }
}
