@extends('layouts.app')

@section('title', 'Verify OTP - ' . __('messages.brand_name'))

@section('content')
<div style="max-width: 480px; margin: 60px auto 100px; padding: 0 20px;">
    <div style="background: #ffffff; border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 40px; box-shadow: var(--shadow-md); text-align: center;">
        
        <div style="width: 60px; height: 60px; border-radius: 50%; background: #ecfdf5; color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; margin: 0 auto 20px;">
            <i class="fa-solid fa-key"></i>
        </div>

        <h1 style="font-size: 1.8rem; font-weight: 800; color: #0f172a; margin-bottom: 8px;">Enter Verification Code</h1>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 25px;">
            {{ __('messages.otp_sent_to') }} <strong style="color: #0f172a;">{{ $phone }}</strong>
        </p>

        @if($demoOtp)
            <div style="background: #f0fdfa; border: 1px solid #ccfbf1; border-radius: var(--radius-sm); padding: 12px; margin-bottom: 20px; font-size: 0.85rem; color: #0f766e;">
                <i class="fa-solid fa-code"></i> Local Dev OTP: <strong>{{ $demoOtp }}</strong>
            </div>
        @endif

        <form action="{{ route('patient.verify_otp') }}" method="POST">
            @csrf
            <input type="hidden" name="phone" value="{{ $phone }}">

            <div style="text-align: left; margin-bottom: 24px;">
                <label class="form-label" style="text-align: center; display: block;">{{ __('messages.enter_otp') }}</label>
                <input type="text" name="otp" maxlength="6" class="bar-input" 
                       style="width: 100%; font-size: 1.8rem; letter-spacing: 8px; text-align: center; font-weight: 800; padding: 10px;" 
                       required autofocus value="{{ $demoOtp ?? '' }}">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 13px; font-size: 1rem;">
                <i class="fa-solid fa-lock-open"></i> {{ __('messages.verify_and_login') }}
            </button>
        </form>

        <form action="{{ route('patient.send_otp') }}" method="POST" style="margin-top: 20px;">
            @csrf
            <input type="hidden" name="phone" value="{{ $phone }}">
            <button type="submit" style="background: none; border: none; color: var(--primary); font-weight: 600; cursor: pointer; font-size: 0.9rem;">
                <i class="fa-solid fa-rotate-right"></i> {{ __('messages.resend_otp') }}
            </button>
        </form>
    </div>
</div>
@endsection
