<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Doctor;
use App\Services\CrmSyncService;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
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
     * Master Appointments List & Calendar
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $doctorId = $request->query('doctor_id');
        $branchId = $request->query('branch_id');
        $date = $request->query('date');
        $search = $request->query('q');

        $query = Appointment::with(['doctor', 'patient', 'branch', 'treatment', 'invoice']);

        if ($status) {
            $query->where('status', $status);
        }
        if ($doctorId) {
            $query->where('doctor_id', $doctorId);
        }
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }
        if ($date) {
            $query->whereDate('appointment_datetime', $date);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('appointment_number', 'like', "%{$search}%")
                    ->orWhereHas('patient', function ($pq) use ($search) {
                        $pq->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        $appointments = $query->orderBy('appointment_datetime', 'desc')->paginate(15);

        $doctors = Doctor::where('is_available', true)->get();
        $branches = Branch::where('is_active', true)->get();

        return view('admin.appointments.index', compact('appointments', 'doctors', 'branches', 'status', 'doctorId', 'branchId', 'date', 'search'));
    }

    /**
     * Show single appointment details
     */
    public function show(int $id): View
    {
        $appointment = Appointment::with(['doctor.branch', 'patient', 'treatment', 'invoice.payments', 'medicalRecords'])
            ->findOrFail($id);

        $doctors = Doctor::where('is_available', true)->get();

        return view('admin.appointments.show', compact('appointment', 'doctors'));
    }

    /**
     * Update appointment status or reassign doctor
     */
    public function updateStatus(Request $request, int $id)
    {
        $appointment = Appointment::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:confirmed,pending,completed,cancelled,rescheduled',
            'doctor_id' => 'nullable|exists:doctors,id',
            'doctor_notes' => 'nullable|string',
            'payment_status' => 'nullable|in:unpaid,paid,refunded',
        ]);

        if (!empty($validated['doctor_id'])) {
            $appointment->doctor_id = $validated['doctor_id'];
        }

        $appointment->status = $validated['status'];
        if (!empty($validated['doctor_notes'])) {
            $appointment->doctor_notes = $validated['doctor_notes'];
        }
        if (!empty($validated['payment_status'])) {
            $appointment->payment_status = $validated['payment_status'];
            if ($appointment->invoice) {
                $appointment->invoice->update(['status' => $validated['payment_status']]);
            }
        }

        $appointment->save();

        // Push update to CRM
        $this->crmSyncService->updateAppointmentInCrm($appointment, 'status_change');

        return redirect()->back()->with('success', 'Appointment updated and synced with CRM.');
    }

    /**
     * Push to CRM manually
     */
    public function pushToCrm(int $id)
    {
        $appointment = Appointment::findOrFail($id);
        $success = $this->crmSyncService->pushAppointmentToCrm($appointment);

        if ($success) {
            return redirect()->back()->with('success', 'Appointment successfully pushed to CRM.');
        }

        return redirect()->back()->with('error', 'CRM push failed. Check CRM Sync logs.');
    }
}
