@extends('layouts.app')

@section('title', __('messages.campaign_botox_title') . ' - ' . __('messages.brand_name'))

@push('styles')
<style>
    .campaign-hero-grid {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 50px;
        align-items: center;
    }
    .campaign-features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 25px;
    }
    @media (max-width: 992px) {
        .campaign-hero-grid { grid-template-columns: 1fr; gap: 35px; }
    }
</style>
@endpush

@section('content')
<div style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #fff; padding: 70px 20px 90px;">
    <div class="campaign-hero-grid">
        <div>
            <span class="badge badge-primary" style="background: rgba(20, 184, 166, 0.2); color: #2dd4bf; margin-bottom: 15px;">
                Specialist Aesthetic Campaign
            </span>
            <h1 style="font-size: 2.8rem; font-weight: 800; line-height: 1.2; margin-bottom: 16px;">
                {{ __('messages.campaign_botox_title') }}
            </h1>
            <p style="font-size: 1.1rem; color: #cbd5e1; line-height: 1.7; margin-bottom: 25px;">
                {{ __('messages.campaign_botox_subtitle') }}
            </p>
            <div style="display: flex; gap: 20px; font-size: 0.9rem; color: #94a3b8; margin-bottom: 30px;">
                <span><i class="fa-solid fa-circle-check" style="color: #10b981;"></i> 100% Authentic Allergan</span>
                <span><i class="fa-solid fa-circle-check" style="color: #10b981;"></i> No Downtime</span>
                <span><i class="fa-solid fa-circle-check" style="color: #10b981;"></i> Doctor Administered</span>
            </div>
            <a href="#inquiry-box" class="btn btn-accent" style="padding: 12px 28px; font-size: 1rem;">
                <i class="fa-solid fa-gift"></i> {{ __('messages.claim_offer') }} (AED 799 / Area)
            </a>
        </div>

        <div id="inquiry-box" style="background: #ffffff; border-radius: var(--radius-lg); padding: 35px; color: #0f172a; box-shadow: var(--shadow-lg);">
            <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 6px;">{{ __('messages.get_free_consultation') }}</h3>
            <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 20px;">Direct CRM appointment coordination.</p>

            <form action="{{ route('lead.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="campaign_source" value="campaign_botox">
                <input type="hidden" name="service_interested" value="Botox Anti-Wrinkle Treatment">
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label class="form-label">{{ __('messages.patient_full_name') }} *</label>
                        <input type="text" name="name" class="bar-input" style="width: 100%;" required placeholder="Your full name">
                    </div>
                    <div>
                        <label class="form-label">{{ __('messages.patient_phone') }} *</label>
                        <input type="tel" name="phone" class="bar-input" style="width: 100%;" required placeholder="+971 50 ...">
                    </div>
                    <div>
                        <label class="form-label">{{ __('messages.select_branch') }}</label>
                        <select name="branch_id" class="bar-select" style="width: 100%;">
                            @foreach($branches as $br)
                                <option value="{{ $br->id }}">{{ $br->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 5px;">
                        <i class="fa-solid fa-calendar-check"></i> Book Consultation Now
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div style="max-width: 1200px; margin: 60px auto 90px; padding: 0 20px;">
    <h2 style="font-size: 2rem; font-weight: 800; text-align: center; margin-bottom: 40px;">Why Arzu Clinic for Botox?</h2>
    
    <div class="campaign-features-grid">
        <div class="card" style="text-align: center; padding: 30px;">
            <i class="fa-solid fa-user-doctor" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 15px;"></i>
            <h4 style="font-weight: 700; margin-bottom: 8px;">Board-Certified Specialists Only</h4>
            <p style="font-size: 0.9rem; color: #64748b;">All injections are performed by licensed dermatologists and aesthetic physicians.</p>
        </div>
        <div class="card" style="text-align: center; padding: 30px;">
            <i class="fa-solid fa-face-smile" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 15px;"></i>
            <h4 style="font-weight: 700; margin-bottom: 8px;">Natural, Expressive Results</h4>
            <p style="font-size: 0.9rem; color: #64748b;">Micro-dosing technique ensures relaxed lines without any frozen appearance.</p>
        </div>
        <div class="card" style="text-align: center; padding: 30px;">
            <i class="fa-solid fa-clock-rotate-left" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 15px;"></i>
            <h4 style="font-weight: 700; margin-bottom: 8px;">Post-Care CRM Follow-Up</h4>
            <p style="font-size: 0.9rem; color: #64748b;">Automated 14-day touch-up review synchronized with your medical file.</p>
        </div>
    </div>
</div>
@endsection
