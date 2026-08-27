@extends('layouts.app')

@section('title', __('messages.specializations') . ' - ' . __('messages.brand_name'))

@section('content')
<div style="max-width: 1240px; margin: 40px auto 90px; padding: 0 20px;">
    <div style="text-align: center; max-width: 750px; margin: 0 auto 50px;">
        <span class="badge badge-primary" style="margin-bottom: 10px;">Clinical Departments</span>
        <h1 style="font-size: 2.4rem; font-weight: 800; color: #0f172a; margin-bottom: 12px;">{{ __('messages.specializations') }}</h1>
        <p style="color: var(--text-muted); font-size: 1.05rem;">
            Explore our specialized clinical departments led by board-certified physicians.
        </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px;">
        @foreach($specializations as $spec)
            <div style="background: #ffffff; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 32px; box-shadow: var(--shadow-sm); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div style="width: 50px; height: 50px; border-radius: var(--radius-sm); background: #f0fdfa; color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 20px;">
                        <i class="fa-solid fa-stethoscope"></i>
                    </div>
                    <h3 style="font-size: 1.3rem; font-weight: 800; color: #0f172a; margin-bottom: 10px;">{{ $spec->name }}</h3>
                    <p style="color: #64748b; font-size: 0.9rem; line-height: 1.7; margin-bottom: 20px;">
                        {{ $spec->description }}
                    </p>
                </div>
                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 0.85rem; color: #64748b; margin-bottom: 18px; border-top: 1px solid #f1f5f9; padding-top: 12px;">
                        <span><i class="fa-solid fa-user-doctor" style="color: var(--primary);"></i> {{ $spec->doctors_count }} Doctors</span>
                        <span><i class="fa-solid fa-hand-holding-medical" style="color: var(--primary);"></i> {{ $spec->treatments_count }} Procedures</span>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('doctors.index', ['specialty' => $spec->slug]) }}" class="btn btn-outline" style="flex: 1;">
                            Doctors
                        </a>
                        <a href="{{ route('treatments.index', ['specialty' => $spec->slug]) }}" class="btn btn-primary" style="flex: 1.2;">
                            Services
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
