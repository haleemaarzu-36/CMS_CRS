@extends('layouts.patient')

@section('title', __('messages.my_records') . ' - ' . __('messages.brand_name'))

@section('content')
<div class="portal-top-bar">
    <div class="portal-top-title">
        <h1>{{ __('messages.medical_records_title') }}</h1>
        <p style="color: #64748b;">Secure access to prescriptions, diagnostic notes, and lab reports synced with CRM.</p>
    </div>
    <form action="{{ route('patient.records.sync_now') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline">
            <i class="fa-solid fa-arrows-rotate"></i> Sync from Clinic CRM
        </button>
    </form>
</div>

<!-- Type Filter Tabs -->
<div style="display: flex; gap: 10px; margin-bottom: 25px; flex-wrap: wrap;">
    <a href="{{ route('patient.records') }}" class="btn {{ !$type ? 'btn-primary' : 'btn-outline' }} btn-sm">
        All Documents ({{ $counts['all'] }})
    </a>
    <a href="{{ route('patient.records', ['type' => 'prescription']) }}" class="btn {{ $type === 'prescription' ? 'btn-primary' : 'btn-outline' }} btn-sm">
        {{ __('messages.prescriptions') }} ({{ $counts['prescription'] }})
    </a>
    <a href="{{ route('patient.records', ['type' => 'lab_report']) }}" class="btn {{ $type === 'lab_report' ? 'btn-primary' : 'btn-outline' }} btn-sm">
        {{ __('messages.lab_reports') }} ({{ $counts['lab_report'] }})
    </a>
    <a href="{{ route('patient.records', ['type' => 'medical_report']) }}" class="btn {{ $type === 'medical_report' ? 'btn-primary' : 'btn-outline' }} btn-sm">
        {{ __('messages.medical_reports') }} ({{ $counts['medical_report'] }})
    </a>
</div>

<!-- Records Grid -->
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px;">
    @forelse($records as $rec)
        <div class="card" style="margin: 0; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                    <span class="badge {{ $rec->record_type === 'prescription' ? 'badge-primary' : ($rec->record_type === 'lab_report' ? 'badge-warning' : 'badge-secondary') }}">
                        {{ $rec->type_label }}
                    </span>
                    <span style="font-size: 0.8rem; color: #94a3b8;">
                        <i class="fa-regular fa-calendar"></i> {{ $rec->record_date->format('M d, Y') }}
                    </span>
                </div>

                <h3 style="font-size: 1.15rem; font-weight: 800; color: #0f172a; margin-bottom: 8px;">
                    {{ $rec->title }}
                </h3>

                @if($rec->doctor)
                    <p style="font-size: 0.85rem; color: var(--primary); font-weight: 600; margin-bottom: 10px;">
                        <i class="fa-solid fa-user-doctor"></i> Dr. {{ $rec->doctor->name }}
                    </p>
                @endif

                @if($rec->diagnosis)
                    <p style="font-size: 0.85rem; color: #64748b; line-height: 1.6; margin-bottom: 15px;">
                        <strong>{{ __('messages.diagnosis') }}:</strong> {{ Str::limit($rec->diagnosis, 90) }}
                    </p>
                @endif
            </div>

            <div style="border-top: 1px solid #f1f5f9; padding-top: 15px; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 0.75rem; color: #94a3b8;"><i class="fa-solid fa-link"></i> {{ $rec->crm_record_id }}</span>
                <a href="{{ route('patient.records.show', $rec->id) }}" class="btn btn-primary btn-sm">
                    <i class="fa-regular fa-eye"></i> View & Print
                </a>
            </div>
        </div>
    @empty
        <div style="grid-column: 1 / -1; text-align: center; padding: 60px; background: #fff; border-radius: var(--radius-md); border: 1px solid var(--border);">
            <i class="fa-solid fa-folder-open" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 12px;"></i>
            <p style="color: #64748b;">No documents found in this category.</p>
        </div>
    @endforelse
</div>

<div style="margin-top: 30px;">
    {{ $records->withQueryString()->links() }}
</div>
@endsection
