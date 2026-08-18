<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\MedicalRecord;
use App\Services\CrmSyncService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    protected CrmSyncService $crmSyncService;

    public function __construct(CrmSyncService $crmSyncService)
    {
        $this->crmSyncService = $crmSyncService;
    }

    /**
     * Patient Dashboard Overview
     */
    public function index(): View
    {
        $patient = Auth::guard('patient')->user();

        $upcomingAppointments = Appointment::where('patient_id', $patient->id)
            ->where('appointment_datetime', '>=', now())
            ->whereIn('status', ['confirmed', 'pending', 'rescheduled'])
            ->with(['doctor', 'branch', 'treatment'])
            ->orderBy('appointment_datetime', 'asc')
            ->take(3)
            ->get();

        $recentRecords = MedicalRecord::where('patient_id', $patient->id)
            ->with('doctor')
            ->orderBy('record_date', 'desc')
            ->take(4)
            ->get();

        $unpaidInvoices = Invoice::where('patient_id', $patient->id)
            ->where('status', 'unpaid')
            ->orderBy('invoice_date', 'desc')
            ->get();

        $stats = [
            'total_appointments' => Appointment::where('patient_id', $patient->id)->count(),
            'total_records' => MedicalRecord::where('patient_id', $patient->id)->count(),
            'unpaid_bills_count' => $unpaidInvoices->count(),
            'unpaid_bills_amount' => $unpaidInvoices->sum('total_amount'),
        ];

        return view('patient.dashboard', compact('patient', 'upcomingAppointments', 'recentRecords', 'unpaidInvoices', 'stats'));
    }
}
