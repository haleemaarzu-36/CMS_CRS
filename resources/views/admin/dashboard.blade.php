@extends('layouts.admin')

@section('title', 'Admin Dashboard - Arzu Clinic')

@section('content')
<div class="admin-top-bar">
    <div class="admin-top-title">
        <h1>Clinical Operations & CRM Control</h1>
        <p>Clinic Management System (Single Source of Truth) Synchronization Dashboard.</p>
    </div>
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <form action="{{ route('admin.crm_logs.retry_all') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline">
                <i class="fa-solid fa-arrows-rotate"></i> Run CRM Sync
            </button>
        </form>
        <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Add Doctor
        </a>
    </div>
</div>

<!-- Responsive Stats KPI Grid -->
<div class="admin-kpi-grid">
    <div class="card" style="padding: 20px; margin: 0;">
        <div style="font-size: 0.8rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Today's Appointments</div>
        <div style="font-size: 1.8rem; font-weight: 800; color: var(--primary); margin-top: 4px;">{{ $stats['today_appointments_count'] }}</div>
    </div>
    <div class="card" style="padding: 20px; margin: 0;">
        <div style="font-size: 0.8rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Registered Patients</div>
        <div style="font-size: 1.8rem; font-weight: 800; color: #0f172a; margin-top: 4px;">{{ $stats['total_patients'] }}</div>
    </div>
    <div class="card" style="padding: 20px; margin: 0;">
        <div style="font-size: 0.8rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Active Doctors</div>
        <div style="font-size: 1.8rem; font-weight: 800; color: #0f172a; margin-top: 4px;">{{ $stats['total_doctors'] }}</div>
    </div>
    <div class="card" style="padding: 20px; margin: 0;">
        <div style="font-size: 0.8rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Monthly Revenue</div>
        <div style="font-size: 1.8rem; font-weight: 800; color: #10b981; margin-top: 4px;">AED {{ number_format($stats['monthly_revenue'], 2) }}</div>
    </div>
    <div class="card" style="padding: 20px; margin: 0;">
        <div style="font-size: 0.8rem; color: #64748b; font-weight: 700; text-transform: uppercase;">CRM Sync Health</div>
        <div style="font-size: 1.8rem; font-weight: 800; color: #0284c7; margin-top: 4px;">{{ $stats['crm_sync_success_rate'] }}%</div>
    </div>
</div>

<!-- Two Columns: Today's Appointments & Recent CRM Logs -->
<div class="admin-grid-2">
    
    <!-- Today's Appointments -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Today's Appointment Schedule</h3>
            <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline btn-sm">View All</a>
        </div>

        @if($todayAppointments->isNotEmpty())
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($todayAppointments as $apt)
                            <tr>
                                <td style="font-weight: 700; color: var(--primary);">
                                    {{ $apt->appointment_datetime->format('h:i A') }}
                                </td>
                                <td>
                                    <strong>{{ $apt->patient->name }}</strong>
                                    <div style="font-size: 0.75rem; color: #64748b;">{{ $apt->patient->phone }}</div>
                                </td>
                                <td>Dr. {{ $apt->doctor->name }}</td>
                                <td>
                                    <span class="badge {{ $apt->status_badge_class }}">{{ ucfirst($apt->status) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="text-align: center; color: #64748b; padding: 25px;">No appointments registered for today yet.</p>
        @endif
    </div>

    <!-- Recent CRM Audit Sync Logs -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">CRM Sync Audit Trail</h3>
            <a href="{{ route('admin.crm_logs.index') }}" class="btn btn-outline btn-sm">Logs</a>
        </div>

        @if($recentSyncLogs->isNotEmpty())
            <div style="display: flex; flex-direction: column; gap: 10px;">
                @foreach($recentSyncLogs as $log)
                    <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 12px; font-size: 0.85rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <span class="badge {{ $log->status === 'success' ? 'badge-success' : 'badge-danger' }}">
                                {{ strtoupper($log->direction) }} • {{ $log->status }}
                            </span>
                            <span style="font-size: 0.75rem; color: #94a3b8;">
                                {{ $log->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <div style="font-weight: 700; color: #0f172a;">{{ $log->event_type }}</div>
                        <div style="font-size: 0.8rem; color: #64748b; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">
                            {{ $log->entity_type }} #{{ $log->entity_id }}
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p style="text-align: center; color: #64748b; padding: 25px;">No CRM sync logs captured yet.</p>
        @endif
    </div>

</div>
@endsection
