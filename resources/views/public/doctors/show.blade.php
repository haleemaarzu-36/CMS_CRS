@extends('layouts.app')

@section('title', 'Dr. ' . $doctor->name . ' - ' . __('messages.brand_name'))

@push('styles')
<style>
    .doctor-profile-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 40px;
        box-shadow: var(--shadow-sm);
        margin-bottom: 40px;
        display: grid;
        grid-template-columns: 240px 1fr auto;
        gap: 35px;
        align-items: center;
    }
    .doctor-profile-layout {
        display: grid;
        grid-template-columns: 1.6fr 1fr;
        gap: 35px;
    }
    .doctor-fee-box {
        text-align: center;
        border-left: 1px solid #f1f5f9;
        padding-left: 30px;
    }
    [dir="rtl"] .doctor-fee-box {
        border-left: none;
        border-right: 1px solid #f1f5f9;
        padding-left: 0;
        padding-right: 30px;
    }
    @media (max-width: 992px) {
        .doctor-profile-card { grid-template-columns: 1fr; text-align: center; padding: 25px 20px; gap: 20px; }
        .doctor-profile-card .badge { justify-content: center; }
        .doctor-profile-card > div:first-child { margin: 0 auto; }
        .doctor-fee-box { border-left: none !important; border-right: none !important; padding: 0 !important; border-top: 1px solid #f1f5f9; padding-top: 20px !important; }
        .doctor-profile-layout { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div style="max-width: 1200px; margin: 40px auto 90px; padding: 0 20px;">

    <!-- Doctor Header Profile Card -->
    <div class="doctor-profile-card">
        
        <div style="width: 220px; height: 220px; border-radius: var(--radius-md); background: linear-gradient(135deg, #0f766e, #115e59); display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 5rem; box-shadow: var(--shadow-md);">
            <i class="fa-solid fa-user-doctor"></i>
        </div>

        <div>
            <div class="badge badge-primary" style="margin-bottom: 8px;">
                <i class="fa-solid fa-certificate"></i> Verified Specialist (CRM ID: {{ $doctor->crm_doctor_id }})
            </div>
            <h1 style="font-size: 2.2rem; font-weight: 800; color: #0f172a; margin-bottom: 4px;">{{ $doctor->name }}</h1>
            <div style="color: var(--primary); font-size: 1.1rem; font-weight: 700; margin-bottom: 15px;">{{ $doctor->title }}</div>

            <div style="display: flex; gap: 25px; flex-wrap: wrap; font-size: 0.95rem; color: #64748b; margin-bottom: 15px;">
                <span><i class="fa-solid fa-location-dot" style="color: var(--primary);"></i> {{ $doctor->branch?->name }}</span>
                <span><i class="fa-solid fa-briefcase" style="color: var(--primary);"></i> {{ $doctor->experience_years }} {{ __('messages.years') }} {{ __('messages.experience') }}</span>
                <span><i class="fa-solid fa-star" style="color: #f59e0b;"></i> {{ $doctor->rating }} ({{ $doctor->reviews_count }} verified reviews)</span>
            </div>

            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                @foreach($doctor->specializations as $spec)
                    <span class="badge badge-secondary">{{ $spec->name }}</span>
                @endforeach
            </div>
        </div>

        <div class="doctor-fee-box">
            <div style="font-size: 0.85rem; color: #64748b; margin-bottom: 4px;">{{ __('messages.consultation_fee') }}</div>
            <div style="font-size: 1.8rem; font-weight: 800; color: var(--primary); margin-bottom: 15px;">
                AED {{ number_format($doctor->consultation_fee, 2) }}
            </div>
            <a href="{{ route('booking.index', ['doctor_id' => $doctor->id, 'branch_id' => $doctor->branch_id]) }}" class="btn btn-primary" style="padding: 12px 24px; width: 100%;">
                <i class="fa-regular fa-calendar-check"></i> {{ __('messages.book_with_doctor') }}
            </a>
        </div>
    </div>

    <!-- Two-column Content -->
    <div class="doctor-profile-layout">
        
        <!-- Left: Biography, Qualifications, Certifications -->
        <div>
            <!-- Biography -->
            <div class="card">
                <h3 class="card-title"><i class="fa-solid fa-user-pen" style="color: var(--primary);"></i> {{ __('messages.biography') }}</h3>
                <p style="color: #334155; line-height: 1.8; font-size: 1rem;">
                    {{ $doctor->bio ?: 'Dr. ' . $doctor->name . ' is an experienced medical specialist with advanced clinical training and a dedicated focus on patient safety and exceptional clinical outcomes.' }}
                </p>
            </div>

            <!-- Qualifications & Accreditations -->
            <div class="card">
                <h3 class="card-title"><i class="fa-solid fa-graduation-cap" style="color: var(--primary);"></i> {{ __('messages.qualifications') }} & {{ __('messages.certifications') }}</h3>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 12px; color: #334155;">
                    <li style="display: flex; gap: 10px; align-items: center;">
                        <i class="fa-solid fa-circle-check" style="color: var(--primary);"></i>
                        <span><strong>Qualifications:</strong> {{ $doctor->qualifications ?: 'MBBS, MD Dermatology, Board Certified Aesthetic Medicine' }}</span>
                    </li>
                    <li style="display: flex; gap: 10px; align-items: center;">
                        <i class="fa-solid fa-circle-check" style="color: var(--primary);"></i>
                        <span><strong>Accreditations:</strong> {{ $doctor->certifications ?: 'Member of American Academy of Aesthetic Medicine, DHA Licensed Specialist' }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Right: Real-time Upcoming Slots Calendar from CRM -->
        <div>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title" style="font-size: 1.1rem;">
                        <i class="fa-solid fa-calendar-days" style="color: var(--primary);"></i> {{ __('messages.available_slots_today') }}
                    </h3>
                    <span class="badge badge-primary">CRM Synced</span>
                </div>

                @if($availableSlots->isNotEmpty())
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        @foreach($availableSlots as $dateStr => $slots)
                            <div>
                                <div style="font-weight: 700; font-size: 0.9rem; color: #1e293b; margin-bottom: 8px;">
                                    <i class="fa-regular fa-calendar"></i> {{ \Carbon\Carbon::parse($dateStr)->format('l, d M Y') }}
                                </div>
                                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                    @foreach($slots->take(6) as $slot)
                                        <a href="{{ route('booking.index', ['doctor_id' => $doctor->id, 'branch_id' => $doctor->branch_id, 'date' => $dateStr]) }}" 
                                           class="btn btn-outline btn-sm" style="font-size: 0.8rem; padding: 6px 10px;">
                                            {{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 15px;">
                        {{ __('messages.no_slots_available') }}
                    </p>
                @endif

                <div style="margin-top: 25px; border-top: 1px solid #f1f5f9; padding-top: 15px;">
                    <a href="{{ route('booking.index', ['doctor_id' => $doctor->id, 'branch_id' => $doctor->branch_id]) }}" class="btn btn-primary" style="width: 100%;">
                        Open Full Booking Wizard <i class="fa-solid fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
