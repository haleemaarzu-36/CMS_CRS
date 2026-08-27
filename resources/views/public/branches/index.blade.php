@extends('layouts.app')

@section('title', __('messages.branches') . ' - ' . __('messages.brand_name'))

@section('content')
<div style="max-width: 1240px; margin: 40px auto 90px; padding: 0 20px;">
    
    <div style="text-align: center; max-width: 750px; margin: 0 auto 50px;">
        <span class="badge badge-primary" style="margin-bottom: 10px;">Clinic Network</span>
        <h1 style="font-size: 2.4rem; font-weight: 800; color: #0f172a; margin-bottom: 12px;">{{ __('messages.branches') }}</h1>
        <p style="color: var(--text-muted); font-size: 1.05rem;">
            State-of-the-art facilities situated across premium locations in the United Arab Emirates.
        </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px;">
        @foreach($branches as $branch)
            <div style="background: #ffffff; border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); display: flex; flex-direction: column;">
                <div style="height: 180px; background: linear-gradient(135deg, #042f2c, #0f766e); color: #fff; padding: 24px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="badge badge-primary" style="background: rgba(255,255,255,0.2); color: #fff;">{{ $branch->city }}</span>
                        <span style="font-size: 0.8rem;"><i class="fa-solid fa-circle" style="color: #22c55e; font-size: 0.6rem;"></i> Open Now</span>
                    </div>
                    <div>
                        <h2 style="font-size: 1.4rem; font-weight: 800;">{{ $branch->name }}</h2>
                    </div>
                </div>

                <div style="padding: 28px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                    <div style="display: flex; flex-direction: column; gap: 14px; margin-bottom: 24px;">
                        <div style="display: flex; gap: 12px; color: #334155; font-size: 0.95rem;">
                            <i class="fa-solid fa-location-dot" style="color: var(--primary); margin-top: 4px;"></i>
                            <span>{{ $branch->address }}</span>
                        </div>
                        <div style="display: flex; gap: 12px; color: #334155; font-size: 0.95rem;">
                            <i class="fa-solid fa-phone" style="color: var(--primary); margin-top: 4px;"></i>
                            <a href="tel:{{ $branch->phone }}" onclick="trackCall('{{ $branch->phone }}')">{{ $branch->phone }}</a>
                        </div>
                        <div style="display: flex; gap: 12px; color: #334155; font-size: 0.95rem;">
                            <i class="fa-regular fa-clock" style="color: var(--primary); margin-top: 4px;"></i>
                            <span>{{ $branch->opening_hours }}</span>
                        </div>
                        <div style="display: flex; gap: 12px; color: #334155; font-size: 0.95rem;">
                            <i class="fa-solid fa-user-doctor" style="color: var(--primary); margin-top: 4px;"></i>
                            <span>{{ $branch->doctors->count() }} Specialist Doctors on Duty</span>
                        </div>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <a href="https://maps.google.com/?q={{ urlencode($branch->name . ' ' . $branch->city) }}" target="_blank" class="btn btn-outline" style="flex: 1;">
                            <i class="fa-solid fa-map-location-dot"></i> Directions
                        </a>
                        <a href="{{ route('booking.index', ['branch_id' => $branch->id]) }}" class="btn btn-primary" style="flex: 1.2;">
                            <i class="fa-regular fa-calendar-check"></i> Book Here
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
