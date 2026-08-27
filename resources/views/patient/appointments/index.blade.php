@extends('layouts.patient')

@section('title', __('messages.my_appointments') . ' - ' . __('messages.brand_name'))

@section('content')
<div class="portal-top-bar">
    <div class="portal-top-title">
        <h1>{{ __('messages.my_appointments') }}</h1>
        <p style="color: #64748b;">Manage bookings, reschedule slots, and view historical clinic consultations.</p>
    </div>
    <a href="{{ route('booking.index') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus-circle"></i> {{ __('messages.book_appointment') }}
    </a>
</div>

<!-- Upcoming Appointments Section -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fa-solid fa-calendar-check" style="color: var(--primary);"></i> {{ __('messages.upcoming_appointments') }}
        </h3>
    </div>

    @if($upcomingAppointments->isNotEmpty())
        <div style="display: flex; flex-direction: column; gap: 16px;">
            @foreach($upcomingAppointments as $apt)
                <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 18px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 8px;">
                            <span class="badge {{ $apt->status_badge_class }}">{{ ucfirst($apt->status) }}</span>
                            <span style="font-size: 0.85rem; font-weight: 700; color: #64748b;">#{{ $apt->appointment_number }}</span>
                            <span class="badge badge-secondary" style="font-size: 0.7rem;"><i class="fa-solid fa-link"></i> CRM Synced</span>
                        </div>
                        <h3 style="font-size: 1.15rem; font-weight: 800; color: #0f172a; margin-bottom: 4px;">
                            Dr. {{ $apt->doctor->name }} <span style="font-weight: 400; font-size: 0.85rem; color: #64748b;">({{ $apt->doctor->title }})</span>
                        </h3>
                        <div style="font-size: 0.9rem; color: var(--primary); font-weight: 700; margin-bottom: 4px;">
                            <i class="fa-regular fa-clock"></i> {{ $apt->appointment_datetime->format('l, d M Y - h:i A') }}
                        </div>
                        <div style="font-size: 0.82rem; color: #64748b;">
                            <i class="fa-solid fa-location-dot"></i> {{ $apt->branch->name }}
                        </div>
                    </div>

                    <div style="display: flex; gap: 8px; flex-wrap: wrap; width: auto;">
                        <button type="button" class="btn btn-outline btn-sm" 
                                onclick="openRescheduleModal({{ $apt->id }}, '{{ $apt->doctor->name }}', {{ $apt->doctor_id }}, '{{ $apt->appointment_datetime->format('Y-m-d') }}')">
                            <i class="fa-solid fa-arrows-rotate"></i> {{ __('messages.reschedule') }}
                        </button>
                        <button type="button" class="btn btn-outline btn-sm" style="color: #ef4444; border-color: rgba(239, 68, 68, 0.3);"
                                onclick="openCancelModal({{ $apt->id }}, '{{ $apt->appointment_number }}')">
                            <i class="fa-solid fa-xmark"></i> {{ __('messages.cancel') }}
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div style="text-align: center; padding: 35px 20px; color: #64748b;">
            <p>You have no upcoming appointments scheduled.</p>
            <a href="{{ route('booking.index') }}" class="btn btn-primary btn-sm" style="margin-top: 14px;">Book Consultation</a>
        </div>
    @endif
</div>

<!-- Past Consultations History -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fa-solid fa-clock-rotate-left" style="color: var(--primary);"></i> {{ __('messages.past_appointments') }}
        </h3>
    </div>

    @if($pastAppointments->isNotEmpty())
        <div class="table-responsive">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border); color: #64748b; font-size: 0.8rem; text-transform: uppercase;">
                        <th style="padding: 12px 10px;">{{ __('messages.date') }}</th>
                        <th style="padding: 12px 10px;">{{ __('messages.doctor') }}</th>
                        <th style="padding: 12px 10px;">{{ __('messages.branch') }}</th>
                        <th style="padding: 12px 10px;">{{ __('messages.status') }}</th>
                        <th style="padding: 12px 10px;">{{ __('messages.payment_status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pastAppointments as $past)
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 14px 10px; font-weight: 600;">
                                {{ $past->appointment_datetime->format('M d, Y - h:i A') }}
                            </td>
                            <td style="padding: 14px 10px;">
                                Dr. {{ $past->doctor->name }}
                            </td>
                            <td style="padding: 14px 10px; color: #64748b;">
                                {{ $past->branch->name }}
                            </td>
                            <td style="padding: 14px 10px;">
                                <span class="badge {{ $past->status_badge_class }}">{{ ucfirst($past->status) }}</span>
                            </td>
                            <td style="padding: 14px 10px;">
                                <span class="badge {{ $past->payment_status === 'paid' ? 'badge-success' : 'badge-secondary' }}">
                                    {{ ucfirst($past->payment_status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top: 15px;">
            {{ $pastAppointments->links() }}
        </div>
    @else
        <div style="text-align: center; padding: 30px; color: #64748b;">
            <p>No past appointment history found.</p>
        </div>
    @endif
</div>

<!-- Reschedule Modal -->
<div id="reschedule-modal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: var(--radius-md); max-width: 500px; width: 90%; padding: 30px; box-shadow: var(--shadow-lg);">
        <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 10px;">{{ __('messages.reschedule_title') }}</h3>
        <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 20px;" id="reschedule-modal-subtitle"></p>

        <form id="reschedule-form" method="POST">
            @csrf
            <div style="display: flex; flex-direction: column; gap: 14px;">
                <div>
                    <label class="form-label">{{ __('messages.choose_date') }}</label>
                    <input type="date" name="new_date" id="rs-date" class="bar-input" style="width: 100%;" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" onchange="loadRescheduleSlots()">
                </div>
                <div>
                    <label class="form-label">{{ __('messages.select_new_slot') }}</label>
                    <select name="new_time" id="rs-time" class="bar-select" style="width: 100%;" required>
                        <option value="09:00:00">09:00 AM</option>
                        <option value="09:30:00">09:30 AM</option>
                        <option value="10:00:00">10:00 AM</option>
                        <option value="11:00:00">11:00 AM</option>
                        <option value="14:00:00">02:00 PM</option>
                        <option value="15:00:00">03:00 PM</option>
                        <option value="16:00:00">04:00 PM</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Reason for rescheduling (optional)</label>
                    <textarea name="reason" rows="2" class="bar-input" style="width: 100%;"></textarea>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 15px;">
                    <button type="button" class="btn btn-outline" onclick="closeRescheduleModal()">{{ __('messages.cancel') }}</button>
                    <button type="submit" class="btn btn-primary">Confirm Reschedule</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Cancel Modal -->
<div id="cancel-modal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: var(--radius-md); max-width: 450px; width: 90%; padding: 30px; box-shadow: var(--shadow-lg);">
        <h3 style="font-size: 1.3rem; font-weight: 800; color: #dc2626; margin-bottom: 10px;">{{ __('messages.cancel_appointment') }}</h3>
        <p style="font-size: 0.9rem; color: #64748b; margin-bottom: 20px;" id="cancel-modal-subtitle"></p>

        <form id="cancel-form" method="POST">
            @csrf
            <div style="display: flex; flex-direction: column; gap: 14px;">
                <div>
                    <label class="form-label">Cancellation Reason</label>
                    <textarea name="cancellation_reason" rows="3" class="bar-input" style="width: 100%;" placeholder="Please let us know why you are cancelling..." required></textarea>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 15px;">
                    <button type="button" class="btn btn-outline" onclick="closeCancelModal()">Keep Appointment</button>
                    <button type="submit" class="btn btn-danger">{{ __('messages.confirm_cancellation') }}</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let activeDoctorId = null;

    function openRescheduleModal(aptId, doctorName, docId, currentDate) {
        document.getElementById('reschedule-form').action = `/patient/appointments/${aptId}/reschedule`;
        document.getElementById('reschedule-modal-subtitle').innerText = `Rescheduling consultation with Dr. ${doctorName}`;
        activeDoctorId = docId;
        document.getElementById('rs-date').value = currentDate;
        document.getElementById('reschedule-modal').style.display = 'flex';
        loadRescheduleSlots();
    }

    function closeRescheduleModal() {
        document.getElementById('reschedule-modal').style.display = 'none';
    }

    function loadRescheduleSlots() {
        if (!activeDoctorId) return;
        const date = document.getElementById('rs-date').value;
        fetch(`/api/doctors/${activeDoctorId}/available-slots?date=${date}`)
            .then(res => res.json())
            .then(data => {
                if (data.success && data.slots.length > 0) {
                    const sel = document.getElementById('rs-time');
                    sel.innerHTML = '';
                    data.slots.forEach(s => {
                        const opt = document.createElement('option');
                        opt.value = s.start_time;
                        opt.text = s.formatted_time;
                        sel.appendChild(opt);
                    });
                }
            });
    }

    function openCancelModal(aptId, aptNumber) {
        document.getElementById('cancel-form').action = `/patient/appointments/${aptId}/cancel`;
        document.getElementById('cancel-modal-subtitle').innerText = `Are you sure you want to cancel appointment #${aptNumber}? This will notify the CRM and release the slot.`;
        document.getElementById('cancel-modal').style.display = 'flex';
    }

    function closeCancelModal() {
        document.getElementById('cancel-modal').style.display = 'none';
    }
</script>
@endpush
