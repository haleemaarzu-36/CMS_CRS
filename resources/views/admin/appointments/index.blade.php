@extends('layouts.admin')

@section('title', 'Appointments Master - Arzu Clinic CRM')

@section('content')
<div class="admin-top-bar">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 800; color: #0f172a;">Appointment Master Control</h1>
        <p style="color: #64748b;">Centralized bookings synchronized directly with Clinic Management System.</p>
    </div>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom: 25px;">
    <form action="{{ route('admin.appointments.index') }}" method="GET" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
        <div style="flex: 1.5; min-width: 180px;">
            <label class="form-label">Search Patient / Ref</label>
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Name, Phone, or #APT...">
        </div>
        <div style="flex: 1; min-width: 140px;">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="">All Statuses</option>
                <option value="confirmed" {{ $status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="rescheduled" {{ $status === 'rescheduled' ? 'selected' : '' }}>Rescheduled</option>
                <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>
        <div style="flex: 1; min-width: 150px;">
            <label class="form-label">Doctor</label>
            <select name="doctor_id" class="form-control">
                <option value="">All Doctors</option>
                @foreach($doctors as $doc)
                    <option value="{{ $doc->id }}" {{ $doctorId == $doc->id ? 'selected' : '' }}>Dr. {{ $doc->name_en }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex: 1; min-width: 140px;">
            <label class="form-label">Date</label>
            <input type="date" name="date" value="{{ $date }}" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-filter"></i> Filter
        </button>
        @if($search || $status || $doctorId || $date)
            <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline">Clear</a>
        @endif
    </form>
</div>

<!-- Appointments Table -->
<div class="card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Booking Ref #</th>
                    <th>Appointment Date & Time</th>
                    <th>Patient Details</th>
                    <th>Doctor & Branch</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>CRM Sync</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $apt)
                    <tr>
                        <td style="font-weight: 700; color: var(--primary);">
                            #{{ $apt->appointment_number }}
                        </td>
                        <td>
                            <strong style="color: #0f172a;">{{ $apt->appointment_datetime->format('d M Y') }}</strong>
                            <div style="font-size: 0.8rem; color: #64748b;">{{ $apt->appointment_datetime->format('h:i A') }}</div>
                        </td>
                        <td>
                            <strong>{{ $apt->patient->name }}</strong>
                            <div style="font-size: 0.8rem; color: #64748b;">{{ $apt->patient->phone }}</div>
                        </td>
                        <td>
                            <div>Dr. {{ $apt->doctor->name_en }}</div>
                            <div style="font-size: 0.75rem; color: #64748b;">{{ $apt->branch->name_en }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $apt->status_badge_class }}">{{ ucfirst($apt->status) }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $apt->payment_status === 'paid' ? 'badge-success' : 'badge-warning' }}">
                                {{ ucfirst($apt->payment_status) }}
                            </span>
                        </td>
                        <td>
                            @if($apt->crm_appointment_id)
                                <span class="badge badge-success" title="Synced with CRM ({{ $apt->crm_appointment_id }})">
                                    <i class="fa-solid fa-check-double"></i> Synced
                                </span>
                            @else
                                <form action="{{ route('admin.appointments.push_crm', $apt->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline btn-sm" style="color: #d97706; font-size: 0.7rem; padding: 2px 6px;">
                                        <i class="fa-solid fa-upload"></i> Sync Now
                                    </button>
                                </form>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <a href="{{ route('admin.appointments.show', $apt->id) }}" class="btn btn-outline btn-sm">
                                Inspect
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #64748b;">
                            No appointments found matching your filter criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 15px;">
        {{ $appointments->withQueryString()->links() }}
    </div>
</div>
@endsection
