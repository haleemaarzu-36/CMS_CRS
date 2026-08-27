@extends('layouts.app')

@section('title', __('messages.campaign_skin_title') . ' - ' . __('messages.brand_name'))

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
    @media (max-width: 992px) {
        .campaign-hero-grid { grid-template-columns: 1fr; gap: 35px; }
    }
</style>
@endpush

@section('content')
<div style="background: linear-gradient(135deg, #134e4a 0%, #064e3b 100%); color: #fff; padding: 70px 20px 90px;">
    <div class="campaign-hero-grid">
        <div>
            <span class="badge badge-primary" style="background: rgba(45, 212, 191, 0.2); color: #5eead4; margin-bottom: 15px;">
                Advanced Dermatology & Laser Tech
            </span>
            <h1 style="font-size: 2.8rem; font-weight: 800; line-height: 1.2; margin-bottom: 16px;">
                {{ __('messages.campaign_skin_title') }}
            </h1>
            <p style="font-size: 1.1rem; color: #ccfbf1; line-height: 1.7; margin-bottom: 25px;">
                {{ __('messages.campaign_skin_subtitle') }}
            </p>
            <div style="display: flex; gap: 20px; font-size: 0.9rem; color: #99f6e4; margin-bottom: 30px;">
                <span><i class="fa-solid fa-circle-check" style="color: #34d399;"></i> Pico Laser Glow</span>
                <span><i class="fa-solid fa-circle-check" style="color: #34d399;"></i> Hydrafacial Elite</span>
                <span><i class="fa-solid fa-circle-check" style="color: #34d399;"></i> Custom Peel Protocol</span>
            </div>
            <a href="#inquiry-box" class="btn btn-accent" style="padding: 12px 28px; font-size: 1rem;">
                <i class="fa-solid fa-gift"></i> Book Skin Glow Package (AED 850)
            </a>
        </div>

        <div id="inquiry-box" style="background: #ffffff; border-radius: var(--radius-lg); padding: 35px; color: #0f172a; box-shadow: var(--shadow-lg);">
            <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 6px;">{{ __('messages.get_free_consultation') }}</h3>
            <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 20px;">Direct CRM appointment coordination.</p>

            <form action="{{ route('lead.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="campaign_source" value="campaign_skin_rejuvenation">
                <input type="hidden" name="service_interested" value="Laser & Skin Rejuvenation">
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
@endsection
