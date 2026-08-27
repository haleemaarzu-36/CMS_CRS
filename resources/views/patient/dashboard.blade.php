@extends('layouts.patient')

@section('title', __('messages.my_dashboard') . ' - ' . __('messages.brand_name'))

@section('content')
<div class="portal-top-bar">
    <div class="portal-top-title">
        <h1>{{ __('messages.welcome_patient') }}, {{ $patient->name }}</h1>
        <p>
            CRM Patient ID: <strong style="color: var(--primary);">{{ $patient->crm_patient_id ?: 'CRM-PAT-LOCAL' }}</strong> • {{ $patient->phone }}
        </p>
    </div>
    <a href="{{ route('booking.index') }}" class="btn btn-primary">
        <i class="fa-solid fa-calendar-plus"></i> {{ __('messages.book_appointment') }}
    </a>
</div>

<!-- Responsive KPI Cards -->
<div class="kpi-grid">
    <div class="card" style="padding: 20px; margin: 0; display: flex; align-items: center; gap: 16px;">
        <div style="width: 50px; height: 50px; border-radius: 50%; background: #f0fdfa; color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1.4rem; flex-shrink: 0;">
            <i class="fa-regular fa-calendar-check"></i>
        </div>
        <div>
            <div style="font-size: 0.8rem; color: #64748b; font-weight: 600;">Total Appointments</div>
            <div style="font-size: 1.6rem; font-weight: 800; color: #0f172a;">{{ $stats['total_appointments'] }}</div>
        </div>
    </div>

    <div class="card" style="padding: 20px; margin: 0; display: flex; align-items: center; gap: 16px;">
        <div style="width: 50px; height: 50px; border-radius: 50%; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; flex-shrink: 0;">
            <i class="fa-solid fa-file-prescription"></i>
        </div>
        <div>
            <div style="font-size: 0.8rem; color: #64748b; font-weight: 600;">Medical & Lab Files</div>
            <div style="font-size: 1.6rem; font-weight: 800; color: #0f172a;">{{ $stats['total_records'] }}</div>
        </div>
    </div>

    <div class="card" style="padding: 20px; margin: 0; display: flex; align-items: center; gap: 16px;">
        <div style="width: 50px; height: 50px; border-radius: 50%; background: #fef2f2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; flex-shrink: 0;">
            <i class="fa-solid fa-file-invoice-dollar"></i>
        </div>
        <div>
            <div style="font-size: 0.8rem; color: #64748b; font-weight: 600;">Unpaid Invoices</div>
            <div style="font-size: 1.6rem; font-weight: 800; color: {{ $stats['unpaid_bills_count'] > 0 ? '#dc2626' : '#0f172a' }};">
                {{ $stats['unpaid_bills_count'] }} <span style="font-size: 0.95rem; font-weight: 600;">(AED {{ number_format($stats['unpaid_bills_amount'], 2) }})</span>
            </div>
        </div>
    </div>
</div>

<!-- Two Responsive Columns: Upcoming Appointments & Recent Records -->
<div class="portal-grid-2">
    
    <!-- Upcoming Appointments Card -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ __('messages.upcoming_appointments') }}</h3>
            <a href="{{ route('patient.appointments') }}" class="btn btn-outline btn-sm">{{ __('messages.view_all') }}</a>
        </div>

        @if($upcomingAppointments->isNotEmpty())
            <div style="display: flex; flex-direction: column; gap: 14px;">
                @foreach($upcomingAppointments as $apt)
                    <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
                        <div>
                            <span class="badge {{ $apt->status_badge_class }}" style="margin-bottom: 6px;">{{ ucfirst($apt->status) }}</span>
                            <div style="font-weight: 800; font-size: 1.05rem; color: #0f172a;">Dr. {{ $apt->doctor->name }}</div>
                            <div style="font-size: 0.85rem; color: var(--primary); font-weight: 600; margin-top: 2px;">
                                <i class="fa-regular fa-clock"></i> {{ $apt->appointment_datetime->format('l, d M Y - h:i A') }}
                            </div>
                            <div style="font-size: 0.8rem; color: #64748b; margin-top: 4px;">
                                <i class="fa-solid fa-location-dot"></i> {{ $apt->branch->name }}
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('patient.appointments') }}" class="btn btn-outline btn-sm">
                                Manage
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 35px 20px; color: #64748b;">
                <i class="fa-regular fa-calendar" style="font-size: 2.5rem; color: #cbd5e1; margin-bottom: 12px;"></i>
                <p>No upcoming appointments scheduled.</p>
                <a href="{{ route('booking.index') }}" class="btn btn-primary btn-sm" style="margin-top: 14px;">Book Consultation</a>
            </div>
        @endif
    </div>

    <!-- Recent Medical Records & Labs -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ __('messages.my_records') }}</h3>
            <a href="{{ route('patient.records') }}" class="btn btn-outline btn-sm">{{ __('messages.view_all') }}</a>
        </div>

        @if($recentRecords->isNotEmpty())
            <div style="display: flex; flex-direction: column; gap: 12px;">
                @foreach($recentRecords as $rec)
                    <div style="border-bottom: 1px solid #f1f5f9; padding-bottom: 12px; display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                        <div>
                            <span class="badge badge-secondary" style="font-size: 0.7rem; margin-bottom: 4px;">{{ $rec->type_label }}</span>
                            <div style="font-weight: 700; font-size: 0.95rem; color: #0f172a;">{{ $rec->title }}</div>
                            <div style="font-size: 0.8rem; color: #64748b; margin-top: 2px;">
                                {{ $rec->record_date->format('M d, Y') }} • Dr. {{ $rec->doctor?->name ?? 'Specialist' }}
                            </div>
                        </div>
                        <a href="{{ route('patient.records.show', $rec->id) }}" class="btn btn-outline btn-sm" aria-label="View Document">
                            <i class="fa-regular fa-eye"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 35px 20px; color: #64748b;">
                <i class="fa-solid fa-file-medical" style="font-size: 2.5rem; color: #cbd5e1; margin-bottom: 12px;"></i>
                <p>No medical records on file yet.</p>
            </div>
        @endif
    </div>

</div>
@endsection
