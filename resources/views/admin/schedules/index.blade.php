@extends('layouts.admin')

@section('title', 'Schedules & Slots - Arzu Clinic CRM')

@section('content')
<div class="admin-top-bar">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 800; color: #0f172a;">Doctor Schedules & Slot Manager</h1>
        <p style="color: #64748b;">Inspect live CRM synced availability slots and manage ad-hoc overrides.</p>
    </div>
</div>

<div class="card" style="margin-bottom: 25px;">
    <form action="{{ route('admin.schedules.index') }}" method="GET" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
        <div style="flex: 1; min-width: 220px;">
            <label class="form-label">Doctor</label>
            <select name="doctor_id" class="form-control" onchange="this.form.submit()">
                @foreach($doctors as $doc)
                    <option value="{{ $doc->id }}" {{ $selectedDoctor?->id == $doc->id ? 'selected' : '' }}>
                        Dr. {{ $doc->name_en }} ({{ $doc->branch?->name_en }})
                    </option>
                @endforeach
            </select>
        </div>

        <div style="flex: 1; min-width: 180px;">
            <label class="form-label">Schedule Date</label>
            <input type="date" name="date" class="form-control" value="{{ $selectedDate }}" onchange="this.form.submit()">
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-magnifying-glass"></i> Filter Slots
        </button>
    </form>
</div>

<div class="admin-grid-2">
    
    <!-- Slots Table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                Slots for Dr. {{ $selectedDoctor?->name_en }} on {{ \Carbon\Carbon::parse($selectedDate)->format('l, d M Y') }}
            </h3>
            <span class="badge badge-primary">{{ count($slots) }} Slots</span>
        </div>

        @if(!empty($slots) && count($slots) > 0)
            <div class="table-responsive">
                <table class="data-table">
                <thead>
                    <tr>
                        <th>Time Window</th>
                        <th>Status</th>
                        <th>CRM Slot Ref</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($slots as $slot)
                        <tr>
                            <td style="font-weight: 700; color: #0f172a;">
                                {{ $slot->formatted_time }}
                                @if($slot->is_emergency)
                                    <span class="badge badge-danger" style="margin-left: 6px;">Emergency</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $slot->is_booked ? 'badge-danger' : 'badge-success' }}">
                                    {{ $slot->is_booked ? 'Booked / Blocked' : 'Available' }}
                                </span>
                            </td>
                            <td style="font-size: 0.8rem; color: #64748b;">
                                {{ $slot->crm_slot_id ?: 'LOCAL-' . $slot->id }}
                            </td>
                            <td style="text-align: right;">
                                <form action="{{ route('admin.schedules.toggle_slot', $slot->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline btn-sm">
                                        {{ $slot->is_booked ? 'Unblock' : 'Block Slot' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        @else
            <div style="text-align: center; padding: 40px; color: #64748b;">
                <p>No slots generated for this date.</p>
                @if($selectedDoctor)
                    <form action="{{ route('admin.doctors.sync_schedule', $selectedDoctor->id) }}" method="POST" style="margin-top: 15px;">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-rotate"></i> Pull Slots from CRM
                        </button>
                    </form>
                @endif
            </div>
        @endif
    </div>

    <!-- Create Custom Slot -->
    <div class="card">
        <h3 class="card-title" style="margin-bottom: 15px;">Add Override Slot</h3>
        <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 20px;">
            Create an ad-hoc emergency or walk-in slot directly.
        </p>

        @if($selectedDoctor)
            <form action="{{ route('admin.schedules.store_slot') }}" method="POST">
                @csrf
                <input type="hidden" name="doctor_id" value="{{ $selectedDoctor->id }}">
                <input type="hidden" name="slot_date" value="{{ $selectedDate }}">

                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label class="form-label">Start Time</label>
                        <input type="time" name="start_time" class="form-control" required value="17:30">
                    </div>
                    <div>
                        <label class="form-label">End Time</label>
                        <input type="time" name="end_time" class="form-control" required value="18:00">
                    </div>
                    <div>
                        <label style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem;">
                            <input type="checkbox" name="is_emergency" value="1"> Reserved for Emergency Cases
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary" style="margin-top: 10px;">
                        <i class="fa-solid fa-plus"></i> Create Slot
                    </button>
                </div>
            </form>
        @endif
    </div>

</div>
@endsection
