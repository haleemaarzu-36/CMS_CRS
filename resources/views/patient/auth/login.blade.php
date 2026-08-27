@extends('layouts.app')

@section('title', __('messages.patient_login_title') . ' - ' . __('messages.brand_name'))

@section('content')
<div style="max-width: 480px; margin: 60px auto 100px; padding: 0 20px;">
    <div style="background: #ffffff; border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 40px; box-shadow: var(--shadow-md); text-align: center;">
        
        <div style="width: 60px; height: 60px; border-radius: 50%; background: #f0fdfa; color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1.8rem; margin: 0 auto 20px;">
            <i class="fa-solid fa-hospital-user"></i>
        </div>

        <h1 style="font-size: 1.8rem; font-weight: 800; color: #0f172a; margin-bottom: 8px;">{{ __('messages.patient_login_title') }}</h1>
        <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 20px;">
            {{ __('messages.patient_login_subtitle') }}
        </p>

        @if(session('patient_auth_redirect') || request('redirect') === 'book-appointment')
            <div style="background: #f0fdfa; border: 1.5px solid #14b8a6; border-radius: var(--radius-sm); padding: 14px 16px; margin-bottom: 22px; text-align: left; display: flex; align-items: center; gap: 12px; font-size: 0.92rem; color: #115e59;">
                <i class="fa-solid fa-lock" style="font-size: 1.3rem; color: var(--primary);"></i>
                <div>
                    <strong style="color: #0f172a; font-size: 0.95rem;">Login / Registration Required to Book</strong>
                    <div style="font-size: 0.82rem; color: #475569; margin-top: 2px;">
                        Enter your mobile number to receive a 6-digit OTP. If you are a new patient, your profile will be created automatically.
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('patient.send_otp') }}" method="POST">
            @csrf
            <div style="text-align: left; margin-bottom: 24px;">
                <label class="form-label">{{ __('messages.enter_phone') }}</label>
                <div style="display: flex; gap: 8px;">
                    <input type="tel" name="phone" class="bar-input" style="width: 100%; font-size: 1rem; padding: 12px 14px;" 
                           required placeholder="e.g. +971501234567" value="{{ old('phone', '+971501234567') }}">
                </div>
                <div style="font-size: 0.8rem; color: #64748b; margin-top: 6px;">
                    <i class="fa-brands fa-whatsapp" style="color: #10b981;"></i> Verification OTP will be sent directly via WhatsApp & SMS.
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 13px; font-size: 1rem;">
                <i class="fa-solid fa-paper-plane"></i> {{ __('messages.send_otp') }}
            </button>
        </form>

        <div style="margin-top: 30px; border-top: 1px solid #f1f5f9; padding-top: 20px; font-size: 0.85rem; color: #64748b;">
            Need help? <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', env('WATI_WHATSAPP_NUMBER', '971501234567')) }}" target="_blank" style="color: var(--primary); font-weight: 700;">Chat with Reception</a>
        </div>
    </div>
</div>
@endsection
