@extends('layouts.app')

@section('title', __('messages.about_us') . ' - ' . __('messages.brand_name'))

@push('styles')
<style>
    .about-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: center;
        margin-bottom: 80px;
    }
    @media (max-width: 992px) {
        .about-grid { grid-template-columns: 1fr; gap: 35px; }
    }
</style>
@endpush

@section('content')
<div style="background: linear-gradient(135deg, #042f2c, #0f766e); color: #fff; padding: 70px 20px 80px; text-align: center;">
    <div style="max-width: 800px; margin: 0 auto;">
        <span class="badge badge-primary" style="background: rgba(255,255,255,0.15); color: #fff; margin-bottom: 12px;">Pioneering Healthcare</span>
        <h1 style="font-size: 2.8rem; font-weight: 800; margin-bottom: 15px;">{{ __('messages.about_us') }}</h1>
        <p style="font-size: 1.15rem; color: #e2e8f0; line-height: 1.7;">
            Arzu Healthcare Clinic is a premier healthcare institution combining international clinical standards, specialized aesthetic medicine, and seamless CRM technology.
        </p>
    </div>
</div>

<div style="max-width: 1200px; margin: 60px auto 90px; padding: 0 20px;">
    
    <div class="about-grid">
        <div>
            <span class="badge badge-primary" style="margin-bottom: 10px;">Our Vision</span>
            <h2 style="font-size: 2rem; font-weight: 800; color: #0f172a; margin-bottom: 18px;">Empowering Wellness with Connected Clinical Precision</h2>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 20px;">
                Established with a vision to redefine the patient experience, Arzu Clinic connects leading medical practitioners, board-certified cosmetic physicians, and patient care coordinators across our modern multi-branch network.
            </p>
            <p style="color: #475569; line-height: 1.8;">
                By employing a single-source-of-truth Clinic Management CRM, your diagnosis, prescriptions, lab results, and appointments are always unified, accessible, and protected.
            </p>
        </div>

        <div style="background: #ffffff; border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 40px; box-shadow: var(--shadow-md);">
            <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 20px; color: #0f172a;">Clinical Pillars</h3>
            <div style="display: flex; flex-direction: column; gap: 16px;">
                <div style="display: flex; gap: 15px; align-items: flex-start;">
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #f0fdfa; color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">1</div>
                    <div>
                        <h4 style="font-weight: 700; color: #0f172a;">JCI Quality Standards</h4>
                        <p style="font-size: 0.85rem; color: #64748b;">Stringent hygiene, sterilization, and patient safety protocols.</p>
                    </div>
                </div>
                <div style="display: flex; gap: 15px; align-items: flex-start;">
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #f0fdfa; color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">2</div>
                    <div>
                        <h4 style="font-weight: 700; color: #0f172a;">Multidisciplinary Team</h4>
                        <p style="font-size: 0.85rem; color: #64748b;">Collaborative care across Dermatology, Aesthetics, Plastic Surgery, and General Medicine.</p>
                    </div>
                </div>
                <div style="display: flex; gap: 15px; align-items: flex-start;">
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #f0fdfa; color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">3</div>
                    <div>
                        <h4 style="font-weight: 700; color: #0f172a;">Bilingual Patient Concierge</h4>
                        <p style="font-size: 0.85rem; color: #64748b;">Instant multilingual assistance in English and Arabic.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
