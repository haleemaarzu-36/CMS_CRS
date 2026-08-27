@extends('layouts.app')

@section('title', __('messages.doctors_title') . ' - ' . __('messages.brand_name'))

@push('styles')
<style>
    .filter-bar {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 20px 25px;
        margin-bottom: 40px;
        box-shadow: var(--shadow-sm);
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        align-items: center;
    }
    .bar-input, .bar-select {
        padding: 10px 14px;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        font-size: 0.9rem;
        background: #f8fafc;
        outline: none;
    }
    .bar-input:focus, .bar-select:focus {
        border-color: var(--primary);
        background: #ffffff;
    }
    @media (max-width: 640px) {
        .filter-bar { padding: 16px 14px; flex-direction: column; align-items: stretch; gap: 10px; }
        .filter-bar > div { min-width: 100% !important; }
        .filter-bar .btn { width: 100%; justify-content: center; }
    }
</style>
@endpush

@section('content')
<div style="max-width: 1240px; margin: 40px auto 80px; padding: 0 20px;">
    
    <!-- Page Header -->
    <div style="text-align: center; max-width: 750px; margin: 0 auto 40px;">
        <span class="badge badge-primary" style="margin-bottom: 10px;">Medical & Aesthetic Specialists</span>
        <h1 style="font-size: 2.4rem; font-weight: 800; color: #0f172a; margin-bottom: 12px;">{{ __('messages.doctors_title') }}</h1>
        <p style="color: var(--text-muted); font-size: 1.05rem;">{{ __('messages.doctors_subtitle') }}</p>
    </div>

    <!-- Filter Bar -->
    <form action="{{ route('doctors.index') }}" method="GET" class="filter-bar">
        <div style="flex: 1.5; min-width: 200px;">
            <input type="text" name="q" value="{{ $search }}" class="bar-input" style="width: 100%;" placeholder="Search doctor name or specialty...">
        </div>
        <div style="flex: 1; min-width: 180px;">
            <select name="specialty" class="bar-select" style="width: 100%;" onchange="this.form.submit()">
                <option value="">{{ __('messages.filter_by_specialty') }}</option>
                @foreach($specializations as $spec)
                    <option value="{{ $spec->slug }}" {{ $specialtySlug === $spec->slug ? 'selected' : '' }}>{{ $spec->name }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex: 1; min-width: 180px;">
            <select name="branch" class="bar-select" style="width: 100%;" onchange="this.form.submit()">
                <option value="">{{ __('messages.filter_by_branch') }}</option>
                @foreach($branches as $br)
                    <option value="{{ $br->slug }}" {{ $branchSlug === $br->slug ? 'selected' : '' }}>{{ $br->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-filter"></i> {{ __('messages.filter') }}
        </button>
        @if($search || $specialtySlug || $branchSlug)
            <a href="{{ route('doctors.index') }}" class="btn btn-outline">Clear</a>
        @endif
    </form>

    <!-- Doctors Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 30px;">
        @forelse($doctors as $doctor)
            <div style="background: #ffffff; border: 1px solid var(--border); border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-sm); display: flex; flex-direction: column;">
                <div style="height: 220px; background: linear-gradient(135deg, #0f766e, #134e4a); display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 3.5rem;">
                    <i class="fa-solid fa-user-doctor"></i>
                </div>
                <div style="padding: 24px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <h3 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; margin-bottom: 4px;">{{ $doctor->name }}</h3>
                        <div style="color: var(--primary); font-weight: 600; font-size: 0.9rem; margin-bottom: 8px;">{{ $doctor->title }}</div>
                        <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 12px;">
                            <i class="fa-solid fa-location-dot" style="color: var(--primary);"></i> {{ $doctor->branch?->name }}
                        </p>
                        <div style="display: flex; justify-content: space-between; padding: 10px 0; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; margin-bottom: 16px; font-size: 0.85rem; color: #64748b;">
                            <span><i class="fa-solid fa-briefcase"></i> {{ $doctor->experience_years }} {{ __('messages.years') }} exp</span>
                            <span><i class="fa-solid fa-star" style="color: #f59e0b;"></i> {{ $doctor->rating }} ({{ $doctor->reviews_count }})</span>
                        </div>
                    </div>
                    <div style="display: flex; gap: 10px; margin-top: 10px;">
                        <a href="{{ route('doctors.show', $doctor->slug) }}" class="btn btn-outline" style="flex: 1;">
                            {{ __('messages.view_profile') }}
                        </a>
                        <a href="{{ route('booking.index', ['doctor_id' => $doctor->id, 'branch_id' => $doctor->branch_id]) }}" class="btn btn-primary" style="flex: 1.2;">
                            <i class="fa-regular fa-calendar-check"></i> {{ __('messages.book_appointment') }}
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; background: #ffffff; border-radius: var(--radius-md); border: 1px solid var(--border);">
                <i class="fa-solid fa-user-slash" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 15px;"></i>
                <h3 style="font-size: 1.2rem; font-weight: 700; color: #64748b;">No doctors match your search filters</h3>
                <a href="{{ route('doctors.index') }}" class="btn btn-primary" style="margin-top: 15px;">View All Doctors</a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div style="margin-top: 40px;">
        {{ $doctors->withQueryString()->links() }}
    </div>

</div>
@endsection
