@extends('layouts.app')

@section('title', __('messages.booking_confirmed_title') . ' - ' . __('messages.brand_name'))

@section('content')
<div style="max-width: 750px; margin: 50px auto 90px; padding: 0 20px;">
    <div style="background: #ffffff; border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 45px; box-shadow: var(--shadow-lg); text-align: center;">
        
        <div style="width: 74px; height: 74px; background: #ecfdf5; color: #059669; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.2rem; margin: 0 auto 20px;">
            <i class="fa-solid fa-circle-check"></i>
        </div>

        <h1 style="font-size: 2rem; font-weight: 800; color: #0f172a; margin-bottom: 10px;">
            {{ __('messages.booking_confirmed_title') }}
        </h1>
        <p style="color: var(--text-muted); font-size: 1.05rem; margin-bottom: 30px;">
            {{ __('messages.booking_confirmed_desc') }}
        </p>

        <!-- Booking Details Card -->
        <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 24px; text-align: left; margin-bottom: 30px;">
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); padding-bottom: 14px; margin-bottom: 16px;">
                <div>
                    <span style="font-size: 0.8rem; color: #64748b; font-weight: 700; text-transform: uppercase;">{{ __('messages.appointment_number') }}</span>
                    <h3 style="font-size: 1.2rem; font-weight: 800; color: var(--primary);">#{{ $appointment->appointment_number }}</h3>
                </div>
                <div class="badge badge-success" style="font-size: 0.85rem; padding: 6px 12px;">
                    <i class="fa-solid fa-link"></i> {{ __('messages.synced_with_crm') }}
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; font-size: 0.95rem;">
                <div>
                    <span style="color: #64748b; font-size: 0.85rem; display: block;">{{ __('messages.doctor') }}:</span>
                    <strong style="color: #0f172a;">Dr. {{ $appointment->doctor->name }}</strong>
                    <div style="font-size: 0.8rem; color: var(--primary);">{{ $appointment->doctor->title }}</div>
                </div>

                <div>
                    <span style="color: #64748b; font-size: 0.85rem; display: block;">{{ __('messages.branch') }}:</span>
                    <strong style="color: #0f172a;">{{ $appointment->branch->name }}</strong>
                    <div style="font-size: 0.8rem; color: #64748b;">{{ $appointment->branch->address }}</div>
                </div>

                <div>
                    <span style="color: #64748b; font-size: 0.85rem; display: block;">{{ __('messages.date') }} & {{ __('messages.time') }}:</span>
                    <strong style="color: #0f172a;">{{ $appointment->appointment_datetime->format('l, d M Y \a\t h:i A') }}</strong>
                </div>

                <div>
                    <span style="color: #64748b; font-size: 0.85rem; display: block;">{{ __('messages.payment_status') }}:</span>
                    <span class="badge {{ $appointment->payment_status === 'paid' ? 'badge-success' : 'badge-warning' }}">
                        {{ ucfirst($appointment->payment_status) }} ({{ ucfirst(str_replace('_', ' ', $appointment->payment_method)) }})
                    </span>
                </div>
            </div>
        </div>

        <div style="background: #f0fdfa; border: 1px solid #ccfbf1; border-radius: var(--radius-sm); padding: 16px; margin-bottom: 30px; display: flex; align-items: center; gap: 14px; text-align: left;">
            <i class="fa-brands fa-whatsapp" style="font-size: 2rem; color: #10b981;"></i>
            <div style="font-size: 0.88rem; color: #115e59;">
                <strong>WhatsApp Notification Sent!</strong> A full appointment reminder, clinic GPS map location, and direct cancellation link have been dispatched to your mobile phone via Wati.
            </div>
        </div>

        <!-- Action CTAs -->
        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('patient.appointments') }}" class="btn btn-primary" style="padding: 12px 24px;">
                <i class="fa-solid fa-user-circle"></i> {{ __('messages.go_to_patient_portal') }}
            </a>
            <a href="{{ route('home') }}" class="btn btn-outline" style="padding: 12px 24px;">
                <i class="fa-solid fa-house"></i> Return to Homepage
            </a>
        </div>

    </div>
</div>
@endsection
