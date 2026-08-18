@extends('layouts.app')

@section('title', __('messages.blog') . ' - ' . __('messages.brand_name'))

@section('content')
<div style="max-width: 1200px; margin: 40px auto 90px; padding: 0 20px;">
    
    <div style="text-align: center; max-width: 750px; margin: 0 auto 50px;">
        <span class="badge badge-primary" style="margin-bottom: 10px;">Clinical Insights & Tips</span>
        <h1 style="font-size: 2.4rem; font-weight: 800; color: #0f172a; margin-bottom: 12px;">{{ __('messages.blog') }}</h1>
        <p style="color: var(--text-muted); font-size: 1.05rem;">
            Expert articles and skincare advice written by our specialist physicians.
        </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 30px;">
        
        <div class="card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column;">
            <div style="height: 200px; background: linear-gradient(135deg, #0f766e, #1e293b); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 3rem;">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
            </div>
            <div style="padding: 24px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span class="badge badge-primary" style="margin-bottom: 10px;">Aesthetics</span>
                    <h3 style="font-size: 1.2rem; font-weight: 800; color: #0f172a; margin-bottom: 10px;">
                        The Evolution of Non-Surgical Facial Contouring
                    </h3>
                    <p style="color: #64748b; font-size: 0.9rem; line-height: 1.6; margin-bottom: 15px;">
                        How advanced hyaluronic acid matrices and micro-cannulas deliver natural volume without surgical downtime.
                    </p>
                </div>
                <div style="font-size: 0.8rem; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 12px;">
                    <span>By Dr. Layla Al-Mansoor • 5 min read</span>
                </div>
            </div>
        </div>

        <div class="card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column;">
            <div style="height: 200px; background: linear-gradient(135deg, #115e59, #0f172a); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 3rem;">
                <i class="fa-solid fa-sun"></i>
            </div>
            <div style="padding: 24px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span class="badge badge-warning" style="margin-bottom: 10px;">Dermatology</span>
                    <h3 style="font-size: 1.2rem; font-weight: 800; color: #0f172a; margin-bottom: 10px;">
                        Preventing Hyperpigmentation in Sunny Climates
                    </h3>
                    <p style="color: #64748b; font-size: 0.9rem; line-height: 1.6; margin-bottom: 15px;">
                        Key dermatologist strategies for protecting collagen and treating melasma with medical-grade Pico lasers.
                    </p>
                </div>
                <div style="font-size: 0.8rem; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 12px;">
                    <span>By Dr. Kareem Zaid • 4 min read</span>
                </div>
            </div>
        </div>

        <div class="card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column;">
            <div style="height: 200px; background: linear-gradient(135deg, #134e4a, #042f2c); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 3rem;">
                <i class="fa-solid fa-droplet"></i>
            </div>
            <div style="padding: 24px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span class="badge badge-success" style="margin-bottom: 10px;">Skin Science</span>
                    <h3 style="font-size: 1.2rem; font-weight: 800; color: #0f172a; margin-bottom: 10px;">
                        Why Hydrafacial Is the Ultimate Pre-Event Treatment
                    </h3>
                    <p style="color: #64748b; font-size: 0.9rem; line-height: 1.6; margin-bottom: 15px;">
                        A step-by-step clinical breakdown of vortex suction and antioxidant serum infusion.
                    </p>
                </div>
                <div style="font-size: 0.8rem; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 12px;">
                    <span>By Dr. Sarah Mitchell • 6 min read</span>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
