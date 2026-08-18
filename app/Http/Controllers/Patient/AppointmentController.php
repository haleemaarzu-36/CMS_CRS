<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AvailabilitySlot;
use App\Services\CrmSyncService;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    protected CrmSyncService $crmSyncService;
    protected WhatsAppService $whatsAppService;

    public function __construct(CrmSyncService $crmSyncService, WhatsAppService $whatsAppService)
    {
        $this->crmSyncService = $crmSyncService;
        $this->whatsAppService = $whatsAppService;
    }

    /**
     * Display Upcoming and Past Appointments
     */
    public function index(): View
    {
        $patient = Auth::guard('patient')->user();

        $upcomingAppointments = Appointment::where('patient_id', $patient->id)
            ->where('appointment_datetime', '>=', now()->subHours(2))
            ->whereIn('status', ['confirmed', 'pending', 'rescheduled'])
            ->with(['doctor', 'branch', 'treatment', 'invoice'])
            ->orderBy('appointment_datetime', 'asc')
            ->get();

        $pastAppointments = Appointment::where('patient_id', $patient->id)
            ->where(function ($query) {
                $query->where('appointment_datetime', '<', now()->subHours(2))
                    ->orWhereIn('status', ['completed', 'cancelled']);
            })
            ->with(['doctor', 'branch', 'treatment', 'invoice'])
            ->orderBy('appointment_datetime', 'desc')
            ->paginate(10);

        return view('patient.appointments.index', compact('upcomingAppointments', 'pastAppointments'));
    }

    /**
     * Reschedule an appointment
     */
    public function reschedule(Request $request, int $id)
    {
        $patient = Auth::guard('patient')->user();
        $appointment = Appointment::where('id', $id)
            ->where('patient_id', $patient->id)
            ->firstOrFail();

        $validated = $request->validate([
            'new_date' => 'required|date|after_or_equal:today',
            'new_time' => 'required',
            'reason' => 'nullable|string',
        ]);

        $newDateTime = Carbon::parse($validated['new_date'] . ' ' . $validated['new_time']);

        // Free previous slot
        AvailabilitySlot::where('doctor_id', $appointment->doctor_id)
            ->where('slot_date', $appointment->appointment_datetime->format('Y-m-d'))
            ->where('start_time', $appointment->appointment_datetime->format('H:i:s'))
            ->update(['is_booked' => false, 'status' => 'available']);

        // Mark new slot as booked
        AvailabilitySlot::where('doctor_id', $appointment->doctor_id)
            ->where('slot_date', $validated['new_date'])
            ->where('start_time', $validated['new_time'])
            ->update(['is_booked' => true, 'status' => 'booked']);

        $appointment->update([
            'rescheduled_from' => $appointment->appointment_datetime,
            'appointment_datetime' => $newDateTime,
            'status' => 'rescheduled',
            'patient_notes' => $validated['reason'] ?? $appointment->patient_notes,
        ]);

        // Sync change to CRM
        $this->crmSyncService->updateAppointmentInCrm($appointment, 'reschedule');

        // Send WhatsApp confirmation
        $this->whatsAppService->sendRescheduleConfirmation($appointment);

        return redirect()->route('patient.appointments')
            ->with('success', __('messages.appointment_rescheduled_success'));
    }

    /**
     * Cancel an appointment
     */
    public function cancel(Request $request, int $id)
    {
        $patient = Auth::guard('patient')->user();
        $appointment = Appointment::where('id', $id)
            ->where('patient_id', $patient->id)
            ->firstOrFail();

        $validated = $request->validate([
            'cancellation_reason' => 'nullable|string|max:500',
        ]);

        // Free slot
        AvailabilitySlot::where('doctor_id', $appointment->doctor_id)
            ->where('slot_date', $appointment->appointment_datetime->format('Y-m-d'))
            ->where('start_time', $appointment->appointment_datetime->format('H:i:s'))
            ->update(['is_booked' => false, 'status' => 'available']);

        $appointment->update([
            'status' => 'cancelled',
            'cancellation_reason' => $validated['cancellation_reason'] ?? 'Cancelled by patient',
        ]);

        // Sync cancellation to CRM
        $this->crmSyncService->updateAppointmentInCrm($appointment, 'cancel');

        return redirect()->route('patient.appointments')
            ->with('success', __('messages.appointment_cancelled_success'));
    }
}
