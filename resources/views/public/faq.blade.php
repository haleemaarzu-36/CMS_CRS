@extends('layouts.app')

@section('title', __('messages.faq') . ' - ' . __('messages.brand_name'))

@section('content')
<div style="max-width: 900px; margin: 40px auto 90px; padding: 0 20px;">
    
    <div style="text-align: center; margin-bottom: 50px;">
        <span class="badge badge-primary" style="margin-bottom: 10px;">Questions & Answers</span>
        <h1 style="font-size: 2.4rem; font-weight: 800; color: #0f172a; margin-bottom: 12px;">{{ __('messages.faq') }}</h1>
        <p style="color: var(--text-muted); font-size: 1.05rem;">
            Common inquiries regarding appointment booking, CRM sync, patient records, and treatments.
        </p>
    </div>

    <div style="display: flex; flex-direction: column; gap: 20px;">
        <div class="card" style="padding: 24px;">
            <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 10px;">
                <i class="fa-solid fa-circle-question" style="color: var(--primary);"></i> How does real-time CRM synchronization work?
            </h3>
            <p style="color: #475569; font-size: 0.95rem; line-height: 1.7;">
                Our website and mobile portal connect directly with the clinic's internal Clinic Management System (CRM). When you select a doctor, available slots reflect the doctor's live calendar. Once booked, your appointment is instantly locked in the CRM and confirmed.
            </p>
        </div>

        <div class="card" style="padding: 24px;">
            <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 10px;">
                <i class="fa-solid fa-circle-question" style="color: var(--primary);"></i> How do I login to the Patient Portal?
            </h3>
            <p style="color: #475569; font-size: 0.95rem; line-height: 1.7;">
                You do not need to memorize passwords. Simply enter your registered mobile phone number, and a secure 6-digit One-Time Password (OTP) will be sent to your phone via WhatsApp and SMS for instant access.
            </p>
        </div>

        <div class="card" style="padding: 24px;">
            <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 10px;">
                <i class="fa-solid fa-circle-question" style="color: var(--primary);"></i> Can I view and download my lab results and prescriptions?
            </h3>
            <p style="color: #475569; font-size: 0.95rem; line-height: 1.7;">
                Yes. Under the "Medical Records & Labs" section of your patient portal, you can view your digital prescriptions, doctor diagnostic summaries, and download official lab test reports at any time.
            </p>
        </div>

        <div class="card" style="padding: 24px;">
            <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 10px;">
                <i class="fa-solid fa-circle-question" style="color: var(--primary);"></i> Can I reschedule or cancel an appointment online?
            </h3>
            <p style="color: #475569; font-size: 0.95rem; line-height: 1.7;">
                Yes! Navigate to "My Appointments" in the Patient Portal and click "Reschedule" to pick a new available time slot, or "Cancel Appointment". The change will be immediately reflected in the CRM and doctor roster.
            </p>
        </div>
    </div>

</div>
@endsection
