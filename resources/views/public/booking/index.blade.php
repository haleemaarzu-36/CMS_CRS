@extends('layouts.app')

@section('title', __('messages.book_appointment') . ' - ' . __('messages.brand_name'))

@push('styles')
<style>
    .booking-wrapper {
        max-width: 1100px;
        margin: 40px auto 80px;
        padding: 0 20px;
    }
    .booking-header {
        text-align: center;
        margin-bottom: 35px;
    }
    .booking-steps {
        display: flex;
        justify-content: space-between;
        margin-bottom: 40px;
        position: relative;
        padding: 0 20px;
    }
    .booking-steps::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 50px;
        right: 50px;
        height: 2px;
        background: var(--border);
        z-index: 1;
    }
    .step-item {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        background: var(--bg-body);
        padding: 0 10px;
    }
    .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #ffffff;
        border: 2px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: var(--text-muted);
        transition: all 0.3s;
    }
    .step-item.active .step-circle {
        background: var(--primary);
        border-color: var(--primary);
        color: #ffffff;
        box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.15);
    }
    .step-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-muted);
    }
    .step-item.active .step-label {
        color: var(--primary);
    }

    .booking-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
    }
    .booking-main-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 35px;
        box-shadow: var(--shadow-sm);
    }
    .summary-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        height: fit-content;
        position: sticky;
        top: 90px;
    }

    /* Step containers */
    .step-section {
        display: none;
    }
    .step-section.active {
        display: block;
        animation: fadeIn 0.3s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Doctor Selectable Cards */
    .doctor-picker-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 16px;
        margin-top: 15px;
    }
    .doctor-choice-card {
        border: 2px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 16px;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .doctor-choice-card:hover {
        border-color: var(--primary-light);
        background: #f0fdfa;
    }
    .doctor-choice-card.selected {
        border-color: var(--primary);
        background: #f0fdfa;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.15);
    }

    /* Slot Pills */
    .slots-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 12px;
        margin-top: 15px;
    }
    .slot-pill {
        border: 1px solid var(--border);
        background: #f8fafc;
        border-radius: var(--radius-sm);
        padding: 12px 10px;
        text-align: center;
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.2s;
    }
    .slot-pill:hover {
        border-color: var(--primary);
        background: #ffffff;
    }
    .slot-pill.selected {
        background: var(--primary);
        color: #ffffff;
        border-color: var(--primary);
    }
    .slot-pill.booked {
        opacity: 0.4;
        cursor: not-allowed;
        background: #f1f5f9;
        text-decoration: line-through;
    }

    /* Payment Radio Cards */
    .payment-options {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 15px;
    }
    .payment-option-card {
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 14px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .payment-option-card:hover {
        border-color: var(--primary);
    }
    .payment-option-card.selected {
        border-color: var(--primary);
        background: #f0fdfa;
    }

    @media (max-width: 850px) {
        .booking-grid { grid-template-columns: 1fr; }
        .summary-card { position: static; }
    }
</style>
@endpush

@section('content')
<div class="booking-wrapper">
    <div class="booking-header">
        <span class="badge badge-primary" style="margin-bottom: 10px;">
            <i class="fa-solid fa-bolt"></i> Live CRM Calendar Sync
        </span>
        <h1 style="font-size: 2.2rem; font-weight: 800; color: #0f172a;">{{ __('messages.booking_engine_title') }}</h1>
        <p style="color: var(--text-muted); font-size: 1rem;">
            Real-time appointment slots with our board-certified specialists.
        </p>
    </div>

    <!-- Stepper Navigation -->
    <div class="booking-steps">
        <div class="step-item active" id="step-nav-1">
            <div class="step-circle">1</div>
            <div class="step-label">Branch & Doctor</div>
        </div>
        <div class="step-item" id="step-nav-2">
            <div class="step-circle">2</div>
            <div class="step-label">Date & Time Slot</div>
        </div>
        <div class="step-item" id="step-nav-3">
            <div class="step-circle">3</div>
            <div class="step-label">Patient Details</div>
        </div>
        <div class="step-item" id="step-nav-4">
            <div class="step-circle">4</div>
            <div class="step-label">Payment & Confirm</div>
        </div>
    </div>

    <!-- Authenticated Patient Header Badge -->
    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: var(--radius-md); padding: 14px 20px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div style="display: flex; align-items: center; gap: 10px; color: #065f46;">
            <i class="fa-solid fa-circle-check" style="font-size: 1.2rem; color: #10b981;"></i>
            <span style="font-size: 0.95rem;">Booking for: <strong>{{ $currentPatient->name }}</strong> (<span dir="ltr">{{ $currentPatient->phone }}</span>)</span>
        </div>
        <a href="{{ route('patient.dashboard') }}" class="btn btn-outline btn-sm" style="background: #fff; font-size: 0.82rem;">
            <i class="fa-solid fa-chart-pie"></i> {{ __('messages.patient_portal') }}
        </a>
    </div>

    <form id="booking-form" action="{{ route('booking.store') }}" method="POST">
        @csrf

        <!-- Hidden Booking Inputs -->
        <input type="hidden" name="branch_id" id="input-branch-id" value="{{ $selectedBranchId ?: ($branches->first()?->id ?? '') }}">
        <input type="hidden" name="doctor_id" id="input-doctor-id" value="{{ $selectedDoctorId ?: '' }}">
        <input type="hidden" name="treatment_id" id="input-treatment-id" value="{{ $selectedTreatmentId ?: '' }}">
        <input type="hidden" name="slot_date" id="input-slot-date" value="{{ $selectedDate }}">
        <input type="hidden" name="slot_time" id="input-slot-time" value="">
        <input type="hidden" name="payment_method" id="input-payment-method" value="clinic_counter">

        <div class="booking-grid">
            <!-- Left: Step Forms -->
            <div class="booking-main-card">
                
                <!-- STEP 1: Branch & Doctor -->
                <div class="step-section active" id="step-1">
                    <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 20px; color: #0f172a;">
                        <i class="fa-solid fa-location-dot" style="color: var(--primary);"></i> 1. Select Clinic Branch & Specialist
                    </h3>

                    <div style="margin-bottom: 24px;">
                        <label class="form-label">Select Branch Location</label>
                        <select id="branch-selector" class="bar-select" style="width: 100%;">
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ $selectedBranchId == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }} ({{ $branch->city }}) - {{ $branch->opening_hours }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Choose Specialist Doctor</label>
                        <div class="doctor-picker-grid">
                            @foreach($doctors as $doc)
                                <div class="doctor-choice-card {{ $selectedDoctorId == $doc->id ? 'selected' : '' }}" 
                                     data-doctor-id="{{ $doc->id }}"
                                     data-doctor-name="{{ $doc->name }}"
                                     data-doctor-title="{{ $doc->title }}"
                                     data-doctor-fee="{{ $doc->consultation_fee }}"
                                     data-branch-id="{{ $doc->branch_id }}">
                                    <div style="width: 44px; height: 44px; border-radius: 50%; background: #0f766e; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                                        <i class="fa-solid fa-user-doctor"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; font-size: 0.95rem; color: #0f172a;">{{ $doc->name }}</div>
                                        <div style="font-size: 0.8rem; color: var(--primary);">{{ $doc->title }}</div>
                                        <div style="font-size: 0.8rem; color: #64748b; margin-top: 2px;">
                                            Fee: <strong>AED {{ number_format($doc->consultation_fee, 2) }}</strong>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; margin-top: 30px;">
                        <button type="button" class="btn btn-primary" onclick="goToStep(2)">
                            Continue to Date & Slots <i class="fa-solid fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 2: Date & Available Slots -->
                <div class="step-section" id="step-2">
                    <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 20px; color: #0f172a;">
                        <i class="fa-regular fa-calendar-days" style="color: var(--primary);"></i> 2. Choose Appointment Date & Time
                    </h3>

                    <div style="margin-bottom: 24px;">
                        <label class="form-label">Appointment Date</label>
                        <input type="date" id="date-picker-input" class="bar-input" value="{{ $selectedDate }}" min="{{ date('Y-m-d') }}" style="width: 100%;">
                    </div>

                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <label class="form-label" style="margin: 0;">Available Slots for Selected Date</label>
                            <span id="slot-sync-indicator" style="font-size: 0.8rem; color: var(--primary);">
                                <i class="fa-solid fa-arrows-rotate fa-spin"></i> Checking CRM slots...
                            </span>
                        </div>

                        <div id="slots-container" class="slots-grid">
                            <!-- Populated dynamically via AJAX from CRM -->
                        </div>

                        <div id="no-slots-alert" style="display: none; background: #fffbeb; border: 1px solid #fef3c7; border-radius: var(--radius-sm); padding: 20px; text-align: center; margin-top: 15px;">
                            <i class="fa-solid fa-calendar-xmark" style="font-size: 2rem; color: #d97706; margin-bottom: 10px;"></i>
                            <h4 style="font-weight: 700; color: #92400e;">All slots are booked for this date</h4>
                            <p style="font-size: 0.9rem; color: #78350f; margin-bottom: 15px;">{{ __('messages.waitlist_desc') }}</p>
                            <button type="button" class="btn btn-outline" style="border-color: #d97706; color: #d97706;" onclick="openWaitlistModal()">
                                <i class="fa-solid fa-user-clock"></i> {{ __('messages.join_waitlist') }}
                            </button>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: space-between; margin-top: 35px;">
                        <button type="button" class="btn btn-outline" onclick="goToStep(1)">
                            <i class="fa-solid fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i> {{ __('messages.back') }}
                        </button>
                        <button type="button" class="btn btn-primary" id="btn-to-step-3" onclick="goToStep(3)" disabled>
                            Enter Patient Details <i class="fa-solid fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 3: Patient Information -->
                <div class="step-section" id="step-3">
                    <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 20px; color: #0f172a;">
                        <i class="fa-solid fa-user" style="color: var(--primary);"></i> 3. Patient Information
                    </h3>

                    <div class="alert alert-info" style="margin-bottom: 20px;">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Authenticated Patient: <strong>{{ $currentPatient->name }}</strong> (<span dir="ltr">{{ $currentPatient->phone }}</span>)</span>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <div>
                            <label class="form-label">{{ __('messages.patient_full_name') }} *</label>
                            <input type="text" name="patient_name" id="input-patient-name" class="bar-input" style="width: 100%;" required 
                                   value="{{ $currentPatient->name ?? old('patient_name') }}" placeholder="e.g. Fatima Mansoor">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div>
                                <label class="form-label">{{ __('messages.patient_phone') }} <span style="font-size: 0.75rem; color: #10b981; font-weight: 600;"><i class="fa-solid fa-circle-check"></i> Verified OTP</span></label>
                                <input type="tel" name="patient_phone" id="input-patient-phone" class="bar-input" style="width: 100%; background: #f8fafc; cursor: not-allowed;" readonly 
                                       value="{{ $currentPatient->phone }}">
                            </div>
                            <div>
                                <label class="form-label">{{ __('messages.patient_email') }}</label>
                                <input type="email" name="patient_email" class="bar-input" style="width: 100%;" 
                                       value="{{ $currentPatient->email ?? old('patient_email') }}" placeholder="fatima@example.com">
                            </div>
                        </div>

                        <div>
                            <label class="form-label">{{ __('messages.patient_notes') }}</label>
                            <textarea name="patient_notes" rows="3" class="bar-input" style="width: 100%;" placeholder="Describe symptoms or reasons for your appointment..."></textarea>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: space-between; margin-top: 35px;">
                        <button type="button" class="btn btn-outline" onclick="goToStep(2)">
                            <i class="fa-solid fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i> {{ __('messages.back') }}
                        </button>
                        <button type="button" class="btn btn-primary" onclick="goToStep(4)">
                            Proceed to Confirmation & Payment <i class="fa-solid fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 4: Payment & Confirmation -->
                <div class="step-section" id="step-4">
                    <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 20px; color: #0f172a;">
                        <i class="fa-solid fa-credit-card" style="color: var(--primary);"></i> 4. Payment Preference & Direct CRM Push
                    </h3>

                    <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 15px;">
                        Select how you would like to settle the consultation fee.
                    </p>

                    <div class="payment-options">
                        <div class="payment-option-card selected" onclick="selectPaymentMethod('clinic_counter', this)">
                            <input type="radio" name="pay_opt" checked>
                            <div>
                                <div style="font-weight: 700; color: #0f172a;">{{ __('messages.pay_at_clinic') }}</div>
                                <div style="font-size: 0.8rem; color: #64748b;">Pay via cash or card at the clinic front desk upon arrival.</div>
                            </div>
                        </div>

                        <div class="payment-option-card" onclick="selectPaymentMethod('card_online', this)">
                            <input type="radio" name="pay_opt">
                            <div>
                                <div style="font-weight: 700; color: #0f172a;">{{ __('messages.pay_online_card') }}</div>
                                <div style="font-size: 0.8rem; color: #64748b;">Visa, MasterCard, or Amex with instant digital receipt.</div>
                            </div>
                        </div>

                        <div class="payment-option-card" onclick="selectPaymentMethod('apple_pay', this)">
                            <input type="radio" name="pay_opt">
                            <div>
                                <div style="font-weight: 700; color: #0f172a;">{{ __('messages.pay_apple_pay') }}</div>
                                <div style="font-size: 0.8rem; color: #64748b;">Fast 1-touch digital checkout.</div>
                            </div>
                        </div>
                    </div>

                    <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 18px; margin-top: 25px;">
                        <div style="display: flex; align-items: center; gap: 10px; color: var(--primary); font-weight: 700; font-size: 0.9rem; margin-bottom: 6px;">
                            <i class="fa-solid fa-lock"></i> Direct CRM Confirmation Guarantee
                        </div>
                        <div style="font-size: 0.85rem; color: #64748b;">
                            Upon clicking confirm, your booking is transmitted to our centralized Clinic Management System (CRM) and an instant WhatsApp confirmation with clinic directions is sent to your phone.
                        </div>
                    </div>

                    <div style="display: flex; justify-content: space-between; margin-top: 35px;">
                        <button type="button" class="btn btn-outline" onclick="goToStep(3)">
                            <i class="fa-solid fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i> {{ __('messages.back') }}
                        </button>
                        <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-size: 1rem;">
                            <i class="fa-solid fa-circle-check"></i> Complete & Confirm Appointment
                        </button>
                    </div>
                </div>

            </div>

            <!-- Right: Real-time Booking Summary Sidebar -->
            <div class="summary-card">
                <h4 style="font-size: 1.15rem; font-weight: 800; margin-bottom: 18px; color: #0f172a; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;">
                    Appointment Summary
                </h4>

                <div style="display: flex; flex-direction: column; gap: 14px; font-size: 0.9rem;">
                    <div>
                        <div style="font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Selected Branch</div>
                        <div id="sum-branch" style="font-weight: 700; color: #0f172a;">{{ $branches->first()?->name }}</div>
                    </div>

                    <div>
                        <div style="font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Specialist Doctor</div>
                        <div id="sum-doctor" style="font-weight: 700; color: #0f172a;">Select a doctor</div>
                    </div>

                    <div>
                        <div style="font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Date & Time Slot</div>
                        <div id="sum-datetime" style="font-weight: 700; color: var(--primary);">Choose date & time</div>
                    </div>

                    <div style="border-top: 1px dashed var(--border); padding-top: 14px; margin-top: 6px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px; color: #64748b;">
                            <span>Consultation Fee:</span>
                            <strong id="sum-fee" style="color: #0f172a;">AED 0.00</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px; color: #64748b;">
                            <span>VAT (5%):</span>
                            <strong id="sum-vat" style="color: #0f172a;">AED 0.00</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; font-size: 1.1rem; font-weight: 800; color: var(--primary); border-top: 1px solid #f1f5f9; padding-top: 10px; margin-top: 6px;">
                            <span>Total Payable:</span>
                            <span id="sum-total">AED 0.00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Waitlist Modal -->
<div id="waitlist-modal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: var(--radius-md); max-width: 500px; width: 90%; padding: 30px; box-shadow: var(--shadow-lg);">
        <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 10px;">{{ __('messages.join_waitlist') }}</h3>
        <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 20px;">
            We will prioritize you on the CRM waitlist and notify you via WhatsApp if an appointment slot opens.
        </p>
        <div style="display: flex; flex-direction: column; gap: 12px;">
            <div>
                <label class="form-label">Preferred Time Window</label>
                <select id="wl-time-slot" class="bar-select" style="width: 100%;">
                    <option value="morning">Morning (9:00 AM - 1:00 PM)</option>
                    <option value="afternoon">Afternoon (1:00 PM - 5:00 PM)</option>
                    <option value="evening">Evening (5:00 PM - 9:00 PM)</option>
                    <option value="any">Any Available Slot</option>
                </select>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                <button type="button" class="btn btn-outline" onclick="closeWaitlistModal()">{{ __('messages.cancel') }}</button>
                <button type="button" class="btn btn-primary" onclick="submitWaitlist()">Submit Waitlist Request</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let currentStep = 1;
    let selectedDoctorId = '{{ $selectedDoctorId }}';
    let selectedDoctorName = '';
    let selectedDoctorFee = 0;
    let selectedBranchId = '{{ $selectedBranchId ?: ($branches->first()?->id ?? "") }}';
    let selectedSlotTime = '';

    document.addEventListener('DOMContentLoaded', () => {
        // Handle Branch change
        const branchSelect = document.getElementById('branch-selector');
        branchSelect.addEventListener('change', (e) => {
            selectedBranchId = e.target.value;
            document.getElementById('input-branch-id').value = selectedBranchId;
            document.getElementById('sum-branch').innerText = e.target.options[e.target.selectedIndex].text.split('(')[0].trim();
        });

        // Handle Doctor Card Select
        document.querySelectorAll('.doctor-choice-card').forEach(card => {
            card.addEventListener('click', () => {
                document.querySelectorAll('.doctor-choice-card').forEach(c => c.classList.remove('selected'));
                card.classList.add('selected');

                selectedDoctorId = card.dataset.doctorId;
                selectedDoctorName = card.dataset.doctorName;
                selectedDoctorFee = parseFloat(card.dataset.doctorFee);

                document.getElementById('input-doctor-id').value = selectedDoctorId;
                document.getElementById('sum-doctor').innerText = selectedDoctorName;

                const vat = (selectedDoctorFee * 0.05);
                const total = selectedDoctorFee + vat;

                document.getElementById('sum-fee').innerText = 'AED ' + selectedDoctorFee.toFixed(2);
                document.getElementById('sum-vat').innerText = 'AED ' + vat.toFixed(2);
                document.getElementById('sum-total').innerText = 'AED ' + total.toFixed(2);

                fetchAvailableSlots();
            });
        });

        // Trigger default selection if doctorId is present
        if (selectedDoctorId) {
            const el = document.querySelector(`.doctor-choice-card[data-doctor-id="${selectedDoctorId}"]`);
            if (el) el.click();
        } else {
            const firstDoc = document.querySelector('.doctor-choice-card');
            if (firstDoc) firstDoc.click();
        }

        // Handle Date change
        const dateInput = document.getElementById('date-picker-input');
        dateInput.addEventListener('change', (e) => {
            document.getElementById('input-slot-date').value = e.target.value;
            fetchAvailableSlots();
        });
    });

    function goToStep(step) {
        if (step === 2 && !selectedDoctorId) {
            alert('Please select a doctor first.');
            return;
        }
        if (step === 3 && !selectedSlotTime) {
            alert('Please pick an available time slot.');
            return;
        }

        currentStep = step;
        document.querySelectorAll('.step-section').forEach(s => s.classList.remove('active'));
        document.getElementById(`step-${step}`).classList.add('active');

        document.querySelectorAll('.step-item').forEach((item, idx) => {
            if (idx + 1 <= step) item.classList.add('active');
            else item.classList.remove('active');
        });

        if (step === 2) {
            fetchAvailableSlots();
        }
    }

    function fetchAvailableSlots() {
        if (!selectedDoctorId) return;

        const date = document.getElementById('date-picker-input').value;
        const slotsContainer = document.getElementById('slots-container');
        const noSlotsAlert = document.getElementById('no-slots-alert');
        const indicator = document.getElementById('slot-sync-indicator');

        indicator.style.display = 'inline-block';
        slotsContainer.innerHTML = '';
        noSlotsAlert.style.display = 'none';

        fetch(`/api/doctors/${selectedDoctorId}/available-slots?date=${date}`)
            .then(res => res.json())
            .then(data => {
                indicator.style.display = 'none';
                if (data.success && data.slots.length > 0) {
                    data.slots.forEach(slot => {
                        const pill = document.createElement('div');
                        pill.className = 'slot-pill';
                        pill.innerText = slot.formatted_time;
                        pill.onclick = () => {
                            document.querySelectorAll('.slot-pill').forEach(p => p.classList.remove('selected'));
                            pill.classList.add('selected');
                            selectedSlotTime = slot.start_time;
                            document.getElementById('input-slot-time').value = slot.start_time;
                            document.getElementById('sum-datetime').innerText = `${date} at ${slot.formatted_time}`;
                            document.getElementById('btn-to-step-3').removeAttribute('disabled');
                        };
                        slotsContainer.appendChild(pill);
                    });
                } else {
                    noSlotsAlert.style.display = 'block';
                }
            })
            .catch(err => {
                indicator.style.display = 'none';
                noSlotsAlert.style.display = 'block';
            });
    }

    function selectPaymentMethod(method, el) {
        document.querySelectorAll('.payment-option-card').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        document.getElementById('input-payment-method').value = method;
    }

    function openWaitlistModal() {
        document.getElementById('waitlist-modal').style.display = 'flex';
    }

    function closeWaitlistModal() {
        document.getElementById('waitlist-modal').style.display = 'none';
    }

    function submitWaitlist() {
        const name = document.getElementById('input-patient-name')?.value || prompt('Enter your name:');
        const phone = document.getElementById('input-patient-phone')?.value || prompt('Enter your mobile phone:');

        if (!name || !phone) {
            alert('Name and phone are required for waitlist.');
            return;
        }

        fetch('{{ route("booking.waitlist") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                doctor_id: selectedDoctorId,
                branch_id: selectedBranchId,
                preferred_date: document.getElementById('date-picker-input').value,
                preferred_time_slot: document.getElementById('wl-time-slot').value,
                patient_name: name,
                patient_phone: phone
            })
        })
        .then(res => res.json())
        .then(data => {
            closeWaitlistModal();
            alert(data.message);
        });
    }
</script>
@endpush
