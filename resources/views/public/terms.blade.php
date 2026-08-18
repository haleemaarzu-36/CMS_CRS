@extends('layouts.app')

@section('title', 'Privacy Policy & Terms - ' . __('messages.brand_name'))

@section('content')
<div style="max-width: 900px; margin: 40px auto 90px; padding: 0 20px;">
    <div style="background: #fff; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 40px; box-shadow: var(--shadow-sm);">
        <h1 style="font-size: 2rem; font-weight: 800; color: #0f172a; margin-bottom: 20px;">Privacy Policy & Clinical Terms</h1>
        <p style="color: #64748b; font-size: 0.95rem; line-height: 1.8; margin-bottom: 20px;">
            At Arzu Healthcare Clinic, patient privacy and clinical record security are fundamental priorities.
        </p>
        <h3 style="font-size: 1.2rem; font-weight: 700; color: #0f172a; margin-bottom: 10px;">1. Medical Records & CRM Security</h3>
        <p style="color: #64748b; font-size: 0.95rem; line-height: 1.8; margin-bottom: 20px;">
            Your personal data, health history, diagnostic summaries, and invoices are transmitted via 256-bit encrypted channels directly to our HIPAA-compliant Clinic Management System (CRM).
        </p>
        <h3 style="font-size: 1.2rem; font-weight: 700; color: #0f172a; margin-bottom: 10px;">2. OTP & Communication Policy</h3>
        <p style="color: #64748b; font-size: 0.95rem; line-height: 1.8; margin-bottom: 20px;">
            One-Time Passwords (OTPs) and appointment status updates are transmitted securely via Wati WhatsApp Integration and SMS solely for verifying patient identity and appointment logistics.
        </p>
    </div>
</div>
@endsection
