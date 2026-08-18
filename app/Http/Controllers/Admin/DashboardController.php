<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\CrmSyncLog;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Admin Dashboard with Clinic KPI metrics
     */
    public function index(): View
    {
        $today = Carbon::today();

        $todayAppointments = Appointment::whereDate('appointment_datetime', $today)
            ->with(['doctor', 'patient', 'branch'])
            ->orderBy('appointment_datetime', 'asc')
            ->get();

        $stats = [
            'total_patients' => Patient::count(),
            'total_doctors' => Doctor::where('is_available', true)->count(),
            'today_appointments_count' => $todayAppointments->count(),
            'monthly_revenue' => Invoice::where('status', 'paid')
                ->whereMonth('invoice_date', Carbon::now()->month)
                ->sum('total_amount'),
            'pending_leads' => Lead::where('status', 'new')->count(),
            'crm_sync_success_rate' => CrmSyncLog::count() > 0
                ? round((CrmSyncLog::where('status', 'success')->count() / CrmSyncLog::count()) * 100, 1)
                : 100,
        ];

        $recentLeads = Lead::with('branch')->orderBy('created_at', 'desc')->take(5)->get();
        $recentSyncLogs = CrmSyncLog::orderBy('created_at', 'desc')->take(6)->get();

        return view('admin.dashboard', compact('stats', 'todayAppointments', 'recentLeads', 'recentSyncLogs'));
    }
}
