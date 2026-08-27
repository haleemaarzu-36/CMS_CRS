@extends('layouts.app')

@section('title', __('messages.contact_us') . ' - ' . __('messages.brand_name'))

@push('styles')
<style>
    .contact-grid {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 40px;
    }
    .contact-input-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .contact-form-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 40px;
        box-shadow: var(--shadow-sm);
    }
    @media (max-width: 992px) {
        .contact-grid { grid-template-columns: 1fr; gap: 30px; }
    }
    @media (max-width: 640px) {
        .contact-input-grid { grid-template-columns: 1fr; }
        .contact-form-card { padding: 24px 18px; }
    }
</style>
@endpush

@section('content')
<div style="max-width: 1200px; margin: 40px auto 90px; padding: 0 20px;">
    
    <div style="text-align: center; max-width: 700px; margin: 0 auto 50px;">
        <span class="badge badge-primary" style="margin-bottom: 10px;">Get In Touch</span>
        <h1 style="font-size: 2.4rem; font-weight: 800; color: #0f172a; margin-bottom: 12px;">{{ __('messages.contact_us') }}</h1>
        <p style="color: var(--text-muted); font-size: 1.05rem;">
            Our medical coordinators and front desk representatives are here to assist you 7 days a week.
        </p>
    </div>

    <div class="contact-grid">
        
        <!-- Contact Form -->
        <div class="contact-form-card">
            <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 20px; color: #0f172a;">Send Us a Message</h3>
            
            <form action="{{ route('lead.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="campaign_source" value="contact_page">
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <div>
                        <label class="form-label">{{ __('messages.patient_full_name') }} *</label>
                        <input type="text" name="name" class="bar-input" style="width: 100%;" required placeholder="Your full name">
                    </div>
                    <div class="contact-input-grid">
                        <div>
                            <label class="form-label">{{ __('messages.patient_phone') }} *</label>
                            <input type="tel" name="phone" class="bar-input" style="width: 100%;" required placeholder="+971 50 ...">
                        </div>
                        <div>
                            <label class="form-label">{{ __('messages.patient_email') }}</label>
                            <input type="email" name="email" class="bar-input" style="width: 100%;" placeholder="name@domain.com">
                        </div>
                    </div>
                    <div>
                        <label class="form-label">{{ __('messages.select_branch') }}</label>
                        <select name="branch_id" class="bar-select" style="width: 100%;">
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }} - {{ $branch->city }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Message</label>
                        <textarea name="message" rows="4" class="bar-input" style="width: 100%;" placeholder="Tell us how we can help..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="padding: 12px; font-size: 1rem;">
                        <i class="fa-solid fa-paper-plane"></i> {{ __('messages.submit') }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Quick Contacts -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div class="card" style="padding: 30px;">
                <div style="display: flex; gap: 15px; align-items: center; margin-bottom: 15px;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: #f0fdfa; color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div>
                        <div style="font-size: 0.85rem; color: #64748b;">Centralized Telephone Line</div>
                        <a href="tel:{{ env('CLINIC_PHONE', '+97148002798') }}" style="font-size: 1.2rem; font-weight: 800; color: var(--primary);">
                            {{ env('CLINIC_PHONE', '+971 4 800 2798') }}
                        </a>
                    </div>
                </div>
                <p style="font-size: 0.85rem; color: #64748b;">Working Hours: 8:00 AM to 10:00 PM (Daily)</p>
            </div>

            <div class="card" style="padding: 30px;">
                <div style="display: flex; gap: 15px; align-items: center; margin-bottom: 15px;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: #ecfdf5; color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 1.4rem;">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <div>
                        <div style="font-size: 0.85rem; color: #64748b;">Wati WhatsApp Desk</div>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', env('WATI_WHATSAPP_NUMBER', '971501234567')) }}" target="_blank" style="font-size: 1.2rem; font-weight: 800; color: #10b981;">
                            {{ env('WATI_WHATSAPP_NUMBER', '+971 50 123 4567') }}
                        </a>
                    </div>
                </div>
                <p style="font-size: 0.85rem; color: #64748b;">Instant appointment booking and department routing via WhatsApp.</p>
            </div>

            <div class="card" style="padding: 30px;">
                <div style="display: flex; gap: 15px; align-items: center; margin-bottom: 15px;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <div style="font-size: 0.85rem; color: #64748b;">General & Medical Inquiries</div>
                        <a href="mailto:info@arzuclinic.com" style="font-size: 1.1rem; font-weight: 800; color: #0f172a;">
                            info@arzuclinic.com
                        </a>
                    </div>
                </div>
                <p style="font-size: 0.85rem; color: #64748b;">We respond to all email inquiries within 2 business hours.</p>
            </div>
        </div>

    </div>

</div>
@endsection
