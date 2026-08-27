@extends('layouts.app')

@section('title', __('messages.brand_name') . ' - ' . __('messages.hero_title'))

@push('styles')
<style>
    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, #042f2c 0%, #0f766e 60%, #115e59 100%);
        color: #ffffff;
        padding: 90px 20px 140px;
        position: relative;
        overflow: hidden;
    }
    .hero-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(20, 184, 166, 0.25) 0%, transparent 70%);
        border-radius: 50%;
    }
    .hero-container {
        max-width: 1240px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 50px;
        align-items: center;
        position: relative;
        z-index: 10;
    }
    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 24px;
        color: #ccfbf1;
    }
    .hero-title {
        font-size: 3.2rem;
        font-weight: 800;
        line-height: 1.15;
        margin-bottom: 20px;
        letter-spacing: -0.5px;
    }
    .hero-subtitle {
        font-size: 1.15rem;
        color: #e2e8f0;
        margin-bottom: 35px;
        line-height: 1.7;
        font-weight: 400;
    }
    .hero-actions {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }
    .hero-card {
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        padding: 32px;
        color: var(--text-main);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }
    .hero-card h3 {
        font-size: 1.3rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
    }

    /* Floating Quick Booking Bar */
    .quick-booking-bar {
        max-width: 1200px;
        margin: -70px auto 70px;
        padding: 0 20px;
        position: relative;
        z-index: 20;
    }
    .booking-bar-inner {
        background: #ffffff;
        border-radius: var(--radius-md);
        box-shadow: 0 15px 35px rgba(15, 118, 110, 0.12);
        padding: 24px 30px;
        border: 1px solid rgba(15, 118, 110, 0.1);
        display: grid;
        grid-template-columns: repeat(4, 1fr) auto;
        gap: 20px;
        align-items: flex-end;
    }
    .bar-item {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .bar-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .bar-label i { color: var(--primary); }
    .bar-select, .bar-input {
        padding: 11px 14px;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        font-size: 0.9rem;
        font-weight: 500;
        color: #1e293b;
        outline: none;
        background: #f8fafc;
        transition: border 0.2s;
    }
    .bar-select:focus, .bar-input:focus {
        border-color: var(--primary);
        background: #fff;
    }

    /* Stats Section */
    .stats-section {
        max-width: 1240px;
        margin: 0 auto 80px;
        padding: 0 20px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
    }
    .stat-box {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 28px 20px;
        text-align: center;
        box-shadow: var(--shadow-sm);
        transition: transform 0.2s;
    }
    .stat-box:hover {
        transform: translateY(-4px);
    }
    .stat-number {
        font-size: 2.4rem;
        font-weight: 800;
        color: var(--primary);
        line-height: 1.1;
        margin-bottom: 6px;
    }
    .stat-label {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-muted);
    }

    /* Section General */
    .section-container {
        max-width: 1240px;
        margin: 0 auto 90px;
        padding: 0 20px;
    }
    .section-header {
        text-align: center;
        max-width: 700px;
        margin: 0 auto 50px;
    }
    .section-tag {
        color: var(--primary);
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
        display: block;
    }
    .section-title {
        font-size: 2.2rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 14px;
        line-height: 1.25;
    }
    .section-subtitle {
        color: var(--text-muted);
        font-size: 1.05rem;
    }

    /* Doctors Grid */
    .doctors-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 30px;
    }
    .doctor-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
    }
    .doctor-card:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-6px);
    }
    .doctor-img-wrap {
        height: 240px;
        background: linear-gradient(135deg, #0f766e, #134e4a);
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 4rem;
    }
    .doctor-badge-feat {
        position: absolute;
        top: 15px;
        {{ app()->getLocale() === 'ar' ? 'left: 15px;' : 'right: 15px;' }}
        background: rgba(15, 23, 42, 0.75);
        backdrop-filter: blur(6px);
        color: #fef08a;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    .doctor-body {
        padding: 24px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .doctor-name {
        font-size: 1.25rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .doctor-title {
        color: var(--primary);
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 12px;
    }
    .doctor-meta {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 18px;
        font-size: 0.85rem;
        color: #64748b;
    }

    /* Treatments Grid */
    .treatments-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 24px;
    }
    .treatment-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        transition: all 0.2s ease;
    }
    .treatment-card:hover {
        border-color: var(--primary-light);
        box-shadow: var(--shadow-md);
    }
    .treatment-category {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--primary);
        margin-bottom: 8px;
    }
    .treatment-name {
        font-size: 1.2rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
    }
    .treatment-price {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--accent);
        margin: 12px 0;
    }

    /* Why Choose Us */
    .why-section {
        background: #f0fdfa;
        padding: 80px 20px;
        margin-bottom: 90px;
        border-top: 1px solid #ccfbf1;
        border-bottom: 1px solid #ccfbf1;
    }
    .why-grid {
        max-width: 1240px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
    }
    .why-card {
        background: #ffffff;
        padding: 30px 24px;
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-sm);
        border: 1px solid rgba(20, 184, 166, 0.15);
    }
    .why-icon {
        width: 54px;
        height: 54px;
        border-radius: var(--radius-sm);
        background: var(--primary-soft);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 18px;
    }
    .why-card h4 {
        font-size: 1.15rem;
        font-weight: 700;
        margin-bottom: 10px;
        color: #0f172a;
    }

    @media (max-width: 992px) {
        .hero-container { grid-template-columns: 1fr; gap: 35px; }
        .hero-title { font-size: 2.3rem; }
        .booking-bar-inner { grid-template-columns: 1fr 1fr; gap: 14px; }
        .stats-section { grid-template-columns: 1fr 1fr; gap: 16px; margin: 40px auto 60px; }
        .why-grid { grid-template-columns: 1fr 1fr; gap: 20px; }
        .section-container { margin-bottom: 60px; }
    }
    @media (max-width: 640px) {
        .hero-section { padding: 45px 16px 55px; }
        .hero-title { font-size: 1.85rem; }
        .hero-subtitle { font-size: 0.95rem; margin-bottom: 25px; }
        .hero-card { padding: 22px 18px; }
        .hero-actions { flex-direction: column; width: 100%; }
        .hero-actions .btn { width: 100%; justify-content: center; }
        .quick-booking-bar { margin: 20px auto 40px; }
        .booking-bar-inner { grid-template-columns: 1fr; padding: 18px 16px; }
        .stats-section { grid-template-columns: 1fr 1fr; gap: 12px; margin: 30px auto 50px; }
        .stat-box { padding: 18px 12px; }
        .stat-number { font-size: 1.8rem; }
        .section-title { font-size: 1.65rem; }
        .why-grid { grid-template-columns: 1fr; }
        .why-section { padding: 50px 16px; margin-bottom: 60px; }
        .doctors-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-container">
        <div>
            <div class="hero-badge">
                <i class="fa-solid fa-certificate"></i>
                <span>JCI Accredited & CRM-Connected Clinic</span>
            </div>
            <h1 class="hero-title">{{ __('messages.hero_title') }}</h1>
            <p class="hero-subtitle">{{ __('messages.hero_subtitle') }}</p>
            <div class="hero-actions">
                <a href="{{ route('booking.index') }}" class="btn btn-accent" style="padding: 12px 28px; font-size: 1rem;">
                    <i class="fa-regular fa-calendar-check"></i> {{ __('messages.book_appointment') }}
                </a>
                <a href="{{ route('doctors.index') }}" class="btn btn-outline" style="color: #fff; border-color: rgba(255,255,255,0.4); padding: 12px 24px;">
                    <i class="fa-solid fa-user-doctor"></i> {{ __('messages.find_doctor_cta') }}
                </a>
            </div>
        </div>

        <div class="hero-card">
            <h3>{{ __('messages.quick_booking_title') }}</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 20px;">
                Direct live synchronization with doctor calendars.
            </p>
            <form action="{{ route('booking.index') }}" method="GET">
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label class="bar-label" style="margin-bottom: 5px;"><i class="fa-solid fa-location-dot"></i> {{ __('messages.select_branch') }}</label>
                        <select name="branch_id" class="bar-select" style="width: 100%;">
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }} - {{ $branch->city }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="bar-label" style="margin-bottom: 5px;"><i class="fa-solid fa-stethoscope"></i> {{ __('messages.select_specialty') }}</label>
                        <select name="specialty_id" class="bar-select" style="width: 100%;">
                            <option value="">All Specializations</option>
                            @foreach($specializations as $spec)
                                <option value="{{ $spec->id }}">{{ $spec->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="bar-label" style="margin-bottom: 5px;"><i class="fa-regular fa-calendar"></i> {{ __('messages.choose_date') }}</label>
                        <input type="date" name="date" class="bar-input" style="width: 100%;" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}">
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">
                        <i class="fa-solid fa-magnifying-glass"></i> {{ __('messages.check_availability') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Stats Counter -->
<section class="stats-section">
    <div class="stat-box">
        <div class="stat-number">{{ $stats['patients'] }}</div>
        <div class="stat-label">{{ __('messages.happy_patients') }}</div>
    </div>
    <div class="stat-box">
        <div class="stat-number">{{ $stats['doctors'] }}</div>
        <div class="stat-label">{{ __('messages.expert_doctors') }}</div>
    </div>
    <div class="stat-box">
        <div class="stat-number">{{ $stats['branches'] }}</div>
        <div class="stat-label">{{ __('messages.clinic_branches') }}</div>
    </div>
    <div class="stat-box">
        <div class="stat-number">{{ $stats['treatments'] }}</div>
        <div class="stat-label">{{ __('messages.treatments_done') }}</div>
    </div>
</section>

<!-- Featured Specialists -->
<section class="section-container">
    <div class="section-header">
        <span class="section-tag">{{ __('messages.doctors') }}</span>
        <h2 class="section-title">{{ __('messages.doctors_title') }}</h2>
        <p class="section-subtitle">{{ __('messages.doctors_subtitle') }}</p>
    </div>

    <div class="doctors-grid">
        @foreach($featuredDoctors as $doctor)
            <div class="doctor-card">
                <div class="doctor-img-wrap">
                    <i class="fa-solid fa-user-doctor"></i>
                    @if($doctor->is_featured)
                        <div class="doctor-badge-feat"><i class="fa-solid fa-star"></i> Featured</div>
                    @endif
                </div>
                <div class="doctor-body">
                    <div>
                        <h3 class="doctor-name">{{ $doctor->name }}</h3>
                        <div class="doctor-title">{{ $doctor->title }}</div>
                        <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 12px;">
                            <i class="fa-solid fa-location-dot" style="color: var(--primary);"></i> {{ $doctor->branch?->name }}
                        </p>
                        <div class="doctor-meta">
                            <span><i class="fa-solid fa-briefcase"></i> {{ $doctor->experience_years }} {{ __('messages.years') }} {{ __('messages.experience') }}</span>
                            <span><i class="fa-solid fa-star" style="color: #f59e0b;"></i> {{ $doctor->rating }} ({{ $doctor->reviews_count }})</span>
                        </div>
                    </div>
                    <div style="display: flex; gap: 10px; margin-top: 15px;">
                        <a href="{{ route('doctors.show', $doctor->slug) }}" class="btn btn-outline" style="flex: 1;">
                            {{ __('messages.view_profile') }}
                        </a>
                        <a href="{{ route('booking.index', ['doctor_id' => $doctor->id, 'branch_id' => $doctor->branch_id]) }}" class="btn btn-primary" style="flex: 1.2;">
                            <i class="fa-regular fa-calendar-check"></i> {{ __('messages.book_with_doctor') }}
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div style="text-align: center; margin-top: 40px;">
        <a href="{{ route('doctors.index') }}" class="btn btn-outline" style="padding: 12px 30px;">
            {{ __('messages.view_all') }} {{ __('messages.doctors') }} <i class="fa-solid fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
        </a>
    </div>
</section>

<!-- Why Choose Us -->
<section class="why-section">
    <div class="section-header">
        <span class="section-tag">{{ __('messages.why_choose_us') }}</span>
        <h2 class="section-title">The Standard in Connected Healthcare</h2>
        <p class="section-subtitle">A unified healthcare ecosystem connecting world-class medical expertise with the speed of modern technology.</p>
    </div>

    <div class="why-grid">
        <div class="why-card">
            <div class="why-icon"><i class="fa-solid fa-rotate"></i></div>
            <h4>{{ __('messages.why_1_title') }}</h4>
            <p style="font-size: 0.9rem; color: var(--text-muted);">{{ __('messages.why_1_desc') }}</p>
        </div>
        <div class="why-card">
            <div class="why-icon"><i class="fa-solid fa-user-doctor"></i></div>
            <h4>{{ __('messages.why_2_title') }}</h4>
            <p style="font-size: 0.9rem; color: var(--text-muted);">{{ __('messages.why_2_desc') }}</p>
        </div>
        <div class="why-card">
            <div class="why-icon"><i class="fa-solid fa-microchip"></i></div>
            <h4>{{ __('messages.why_3_title') }}</h4>
            <p style="font-size: 0.9rem; color: var(--text-muted);">{{ __('messages.why_3_desc') }}</p>
        </div>
        <div class="why-card">
            <div class="why-icon"><i class="fa-brands fa-whatsapp"></i></div>
            <h4>{{ __('messages.why_4_title') }}</h4>
            <p style="font-size: 0.9rem; color: var(--text-muted);">{{ __('messages.why_4_desc') }}</p>
        </div>
    </div>
</section>

<!-- Featured Aesthetic Treatments -->
<section class="section-container">
    <div class="section-header">
        <span class="section-tag">{{ __('messages.treatments') }}</span>
        <h2 class="section-title">Signature Aesthetic & Medical Services</h2>
        <p class="section-subtitle">Tailored clinical protocols delivering noticeable, natural results.</p>
    </div>

    <div class="treatments-grid">
        @foreach($featuredTreatments as $treatment)
            <div class="treatment-card">
                <div class="treatment-category">{{ $treatment->category }}</div>
                <h3 class="treatment-name">{{ $treatment->name }}</h3>
                <p style="font-size: 0.88rem; color: #64748b; margin-bottom: 12px;">
                    {{ Str::limit($treatment->description, 100) }}
                </p>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <div class="treatment-price">AED {{ number_format($treatment->price, 2) }}</div>
                    <span style="font-size: 0.8rem; color: #94a3b8;"><i class="fa-regular fa-clock"></i> {{ $treatment->duration_minutes }} mins</span>
                </div>
                <a href="{{ route('booking.index', ['treatment_id' => $treatment->id]) }}" class="btn btn-primary" style="width: 100%;">
                    <i class="fa-regular fa-calendar-plus"></i> {{ __('messages.book_appointment') }}
                </a>
            </div>
        @endforeach
    </div>
</section>

<!-- Consultation Inquiry Lead Form -->
<section class="section-container" style="background: #ffffff; border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 50px 40px; box-shadow: var(--shadow-md);">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center;">
        <div>
            <span class="section-tag">Direct Consultation</span>
            <h2 style="font-size: 2rem; font-weight: 800; color: #0f172a; margin-bottom: 15px;">Have questions? Speak to our Medical Coordinator</h2>
            <p style="color: var(--text-muted); margin-bottom: 25px;">
                Leave your details below and our team will get in touch to guide you through treatments, doctor recommendations, and available appointments.
            </p>
            <div style="display: flex; gap: 15px; align-items: center; color: var(--primary); font-weight: 700;">
                <i class="fa-solid fa-shield-halved" style="font-size: 1.5rem;"></i>
                <span>100% Confidential & Direct CRM Connected</span>
            </div>
        </div>

        <div>
            <form action="{{ route('lead.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="campaign_source" value="homepage_consultation_form">
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label class="form-label">{{ __('messages.patient_full_name') }} *</label>
                        <input type="text" name="name" class="bar-input" style="width: 100%;" required placeholder="e.g. Sara Al-Hashimi">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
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
                        <label class="form-label">Treatment of Interest</label>
                        <select name="service_interested" class="bar-select" style="width: 100%;">
                            <option value="Botox & Anti-Aging">Botox & Anti-Aging</option>
                            <option value="Dermal Fillers & Contouring">Dermal Fillers & Contouring</option>
                            <option value="Laser Skin Rejuvenation">Laser Skin Rejuvenation</option>
                            <option value="Body Contouring & Sculpting">Body Contouring & Sculpting</option>
                            <option value="General Dermatology">General Dermatology</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Message / Questions</label>
                        <textarea name="message" rows="3" class="bar-input" style="width: 100%;" placeholder="How can we assist you?"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="padding: 12px;">
                        <i class="fa-solid fa-paper-plane"></i> {{ __('messages.submit') }} Inquiry
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection
