@extends('layouts.app')

@section('title', __('messages.campaign_offers_title') . ' - ' . __('messages.brand_name'))

@section('content')
<div style="max-width: 1240px; margin: 40px auto 90px; padding: 0 20px;">
    
    <div style="text-align: center; max-width: 750px; margin: 0 auto 50px;">
        <span class="badge badge-warning" style="margin-bottom: 10px; font-size: 0.85rem; padding: 6px 14px;">
            <i class="fa-solid fa-fire"></i> Limited Time Offers
        </span>
        <h1 style="font-size: 2.4rem; font-weight: 800; color: #0f172a; margin-bottom: 12px;">{{ __('messages.campaign_offers_title') }}</h1>
        <p style="color: var(--text-muted); font-size: 1.05rem;">
            Exclusive aesthetic packages with complimentary consultation and CRM loyalty benefits.
        </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px;">
        
        <!-- Package 1 -->
        <div style="background: #ffffff; border: 2px solid var(--primary); border-radius: var(--radius-lg); padding: 35px; box-shadow: var(--shadow-md); display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <span class="badge badge-primary" style="margin-bottom: 10px;">Best Seller</span>
                <h3 style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin-bottom: 8px;">Total Radiance Package</h3>
                <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 20px;">Full face Botox + Deluxe Hydrafacial session + Skin analysis</p>
                <div style="display: flex; align-items: baseline; gap: 10px; margin-bottom: 20px;">
                    <span style="font-size: 2rem; font-weight: 800; color: var(--primary);">AED 1,299</span>
                    <span style="text-decoration: line-through; color: #94a3b8; font-size: 1.1rem;">AED 2,100</span>
                </div>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 10px; font-size: 0.9rem; color: #334155; margin-bottom: 25px;">
                    <li><i class="fa-solid fa-check" style="color: var(--primary);"></i> 3 Areas Allergan Botox</li>
                    <li><i class="fa-solid fa-check" style="color: var(--primary);"></i> 7-Step Hydrafacial Deluxe</li>
                    <li><i class="fa-solid fa-check" style="color: var(--primary);"></i> Free 2-week doctor touch-up check</li>
                </ul>
            </div>
            <a href="{{ route('campaigns.botox') }}" class="btn btn-primary" style="width: 100%; padding: 12px;">
                Claim This Package
            </a>
        </div>

        <!-- Package 2 -->
        <div style="background: #ffffff; border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 35px; box-shadow: var(--shadow-sm); display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <span class="badge badge-warning" style="margin-bottom: 10px;">Facial Glow</span>
                <h3 style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin-bottom: 8px;">Lip Sculpt & Glow Duo</h3>
                <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 20px;">1ml Premium Swiss Dermal Filler + Meso-Glow therapy</p>
                <div style="display: flex; align-items: baseline; gap: 10px; margin-bottom: 20px;">
                    <span style="font-size: 2rem; font-weight: 800; color: var(--accent);">AED 1,450</span>
                    <span style="text-decoration: line-through; color: #94a3b8; font-size: 1.1rem;">AED 2,300</span>
                </div>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 10px; font-size: 0.9rem; color: #334155; margin-bottom: 25px;">
                    <li><i class="fa-solid fa-check" style="color: var(--primary);"></i> 1.0ml Juvederm / Restylane Filler</li>
                    <li><i class="fa-solid fa-check" style="color: var(--primary);"></i> Hyaluronic Acid Meso Infusion</li>
                    <li><i class="fa-solid fa-check" style="color: var(--primary);"></i> Doctor Consultation Included</li>
                </ul>
            </div>
            <a href="{{ route('campaigns.fillers') }}" class="btn btn-primary" style="width: 100%; padding: 12px;">
                Claim This Package
            </a>
        </div>

        <!-- Package 3 -->
        <div style="background: #ffffff; border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 35px; box-shadow: var(--shadow-sm); display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <span class="badge badge-secondary" style="margin-bottom: 10px;">Body Sculpt</span>
                <h3 style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin-bottom: 8px;">Body Shape Trio</h3>
                <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 20px;">3x Fat Freezing Applicators + 2x Skin Tightening</p>
                <div style="display: flex; align-items: baseline; gap: 10px; margin-bottom: 20px;">
                    <span style="font-size: 2rem; font-weight: 800; color: #0f172a;">AED 1,899</span>
                    <span style="text-decoration: line-through; color: #94a3b8; font-size: 1.1rem;">AED 3,200</span>
                </div>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 10px; font-size: 0.9rem; color: #334155; margin-bottom: 25px;">
                    <li><i class="fa-solid fa-check" style="color: var(--primary);"></i> 3 Areas Cryolipolysis Session</li>
                    <li><i class="fa-solid fa-check" style="color: var(--primary);"></i> Radiofrequency Tightening</li>
                    <li><i class="fa-solid fa-check" style="color: var(--primary);"></i> Personalized Nutrition Plan</li>
                </ul>
            </div>
            <a href="{{ route('campaigns.body_contouring') }}" class="btn btn-primary" style="width: 100%; padding: 12px;">
                Claim This Package
            </a>
        </div>

    </div>

</div>
@endsection
