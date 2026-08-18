@extends('layouts.app')

@section('title', __('messages.treatments') . ' - ' . __('messages.brand_name'))

@section('content')
<div style="max-width: 1240px; margin: 40px auto 90px; padding: 0 20px;">
    <div style="text-align: center; max-width: 750px; margin: 0 auto 40px;">
        <span class="badge badge-primary" style="margin-bottom: 10px;">Clinical & Aesthetic Portfolio</span>
        <h1 style="font-size: 2.4rem; font-weight: 800; color: #0f172a; margin-bottom: 12px;">{{ __('messages.treatments') }}</h1>
        <p style="color: var(--text-muted); font-size: 1.05rem;">
            Evidence-based medical procedures tailored for skin rejuvenation, facial contouring, and holistic wellness.
        </p>
    </div>

    <!-- Specialty filter tags -->
    <div style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; margin-bottom: 40px;">
        <a href="{{ route('treatments.index') }}" class="btn {{ !$selectedSpecialty ? 'btn-primary' : 'btn-outline' }}">
            {{ __('messages.all') }}
        </a>
        @foreach($specializations as $spec)
            <a href="{{ route('treatments.index', ['specialty' => $spec->slug]) }}" 
               class="btn {{ $selectedSpecialty === $spec->slug ? 'btn-primary' : 'btn-outline' }}">
                {{ $spec->name }}
            </a>
        @endforeach
    </div>

    <!-- Treatments Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px;">
        @forelse($treatments as $treatment)
            <div style="background: #ffffff; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 28px; box-shadow: var(--shadow-sm); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--primary); margin-bottom: 8px;">
                        {{ $treatment->category }}
                    </div>
                    <h3 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; margin-bottom: 10px;">
                        {{ $treatment->name }}
                    </h3>
                    <p style="color: #64748b; font-size: 0.9rem; line-height: 1.6; margin-bottom: 16px;">
                        {{ $treatment->description }}
                    </p>
                </div>

                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-top: 1px solid #f1f5f9; margin-bottom: 16px;">
                        <div>
                            <span style="font-size: 0.8rem; color: #94a3b8;">Starting from</span>
                            <div style="font-size: 1.3rem; font-weight: 800; color: var(--accent);">
                                AED {{ number_format($treatment->price, 2) }}
                            </div>
                        </div>
                        <span style="font-size: 0.85rem; color: #64748b;"><i class="fa-regular fa-clock"></i> {{ $treatment->duration_minutes }} mins</span>
                    </div>

                    <a href="{{ route('booking.index', ['treatment_id' => $treatment->id]) }}" class="btn btn-primary" style="width: 100%;">
                        <i class="fa-regular fa-calendar-check"></i> {{ __('messages.book_appointment') }}
                    </a>
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                <p>No treatments found in this category.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div style="margin-top: 40px;">
        {{ $treatments->withQueryString()->links() }}
    </div>
</div>
@endsection
