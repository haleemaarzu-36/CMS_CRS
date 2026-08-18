@extends('layouts.admin')

@section('title', 'Appointment #' . $appointment->appointment_number . ' - Arzu Clinic CRM')

@section('content')
<div class="admin-top-bar">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 800; color: #0f172a;">Appointment #{{ $appointment->appointment_number }}</h1>
        <p style="color: #64748b;">CRM Identifier: <strong>{{ $appointment->crm_appointment_id ?: 'Pending CRM Sync' }}</strong></p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
        <form action="{{ route('admin.appointments.push_crm', $appointment->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-cloud-arrow-up"></i> Force CRM Push
            </button>
        </form>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 25px;">
    
    <!-- Details Column -->
    <div>
        <div class="card">
            <h3 class="card-title" style="margin-bottom: 20px;">Appointment Details</h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; font-size: 0.95rem; margin-bottom: 20px;">
                <div>
                    <span style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; font-weight: 700;">Patient:</span>
                    <div style="font-weight: 800; font-size: 1.1rem; color: #0f172a;">{{ $appointment->patient->name }}</div>
                    <div style="color: #64748b; font-size: 0.85rem;">{{ $appointment->patient->phone }} • {{ $appointment->patient->email }}</div>
                </div>

                <div>
                    <span style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; font-weight: 700;">Date & Time:</span>
                    <div style="font-weight: 800; font-size: 1.1rem; color: var(--primary);">{{ $appointment->appointment_datetime->format('l, d M Y') }}</div>
                    <div style="color: #64748b; font-size: 0.85rem;">{{ $appointment->appointment_datetime->format('h:i A') }} (30 mins)</div>
                </div>

                <div>
                    <span style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; font-weight: 700;">Doctor:</span>
                    <div style="font-weight: 700;">Dr. {{ $appointment->doctor->name_en }}</div>
                    <div style="font-size: 0.8rem; color: var(--primary);">{{ $appointment->doctor->title_en }}</div>
                </div>

                <div>
                    <span style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; font-weight: 700;">Branch Location:</span>
                    <div style="font-weight: 700;">{{ $appointment->branch->name_en }}</div>
                    <div style="font-size: 0.8rem; color: #64748b;">{{ $appointment->branch->address_en }}</div>
                </div>
            </div>

            @if($appointment->patient_notes)
                <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 14px; margin-bottom: 20px;">
                    <strong style="font-size: 0.85rem; color: #475569; display: block; margin-bottom: 4px;">Patient Notes / Symptoms:</strong>
                    <div style="font-size: 0.9rem; color: #0f172a;">{{ $appointment->patient_notes }}</div>
                </div>
            @endif

            @if($appointment->doctor_notes)
                <div style="background: #f0fdfa; border: 1px solid #ccfbf1; border-radius: var(--radius-sm); padding: 14px; margin-bottom: 20px;">
                    <strong style="font-size: 0.85rem; color: #0f766e; display: block; margin-bottom: 4px;">Physician Internal Notes:</strong>
                    <div style="font-size: 0.9rem; color: #115e59;">{{ $appointment->doctor_notes }}</div>
                </div>
            @endif
        </div>
    </div>

    <!-- Actions & Status Modifier Form -->
    <div>
        <div class="card">
            <h3 class="card-title" style="margin-bottom: 15px;">Update Status & Reassign</h3>
            
            <form action="{{ route('admin.appointments.update_status', $appointment->id) }}" method="POST">
                @csrf
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label class="form-label">Appointment Status</label>
                        <select name="status" class="form-control" required>
                            <option value="confirmed" {{ $appointment->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="completed" {{ $appointment->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="rescheduled" {{ $appointment->status === 'rescheduled' ? 'selected' : '' }}>Rescheduled</option>
                            <option value="cancelled" {{ $appointment->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Payment Status</label>
                        <select name="payment_status" class="form-control">
                            <option value="unpaid" {{ $appointment->payment_status === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="paid" {{ $appointment->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="refunded" {{ $appointment->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Reassign Doctor</label>
                        <select name="doctor_id" class="form-control">
                            @foreach($doctors as $doc)
                                <option value="{{ $doc->id }}" {{ $appointment->doctor_id == $doc->id ? 'selected' : '' }}>
                                    Dr. {{ $doc->name_en }} ({{ $doc->branch?->name_en }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Doctor / Reception Notes</label>
                        <textarea name="doctor_notes" rows="3" class="form-control">{{ $appointment->doctor_notes }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="margin-top: 10px;">
                        <i class="fa-solid fa-floppy-disk"></i> Update & Push to CRM
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
