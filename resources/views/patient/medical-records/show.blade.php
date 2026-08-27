@extends('layouts.patient')

@section('title', $record->title . ' - ' . __('messages.brand_name'))

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
        <a href="{{ route('patient.records') }}" class="btn btn-outline btn-sm">
            <i class="fa-solid fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i> Back to Documents
        </a>
        <button onclick="window.print()" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-print"></i> {{ __('messages.print') }} Document
        </button>
    </div>

    <!-- Official Clinical Paper Document -->
    <div class="card" style="background: #ffffff; border: 2px solid #e2e8f0;">
        
        <!-- Document Header -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; border-bottom: 2px solid var(--primary); padding-bottom: 20px; margin-bottom: 25px;">
            <div>
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--primary);">
                    <i class="fa-solid fa-heart-pulse"></i> {{ __('messages.brand_name') }}
                </div>
                <div style="font-size: 0.85rem; color: #64748b; margin-top: 2px;">
                    {{ $record->doctor?->branch?->name ?? 'Dubai Healthcare City' }} • Tel: {{ env('CLINIC_PHONE', '+971 4 800 2798') }}
                </div>
            </div>
            <div>
                <span class="badge badge-primary" style="font-size: 0.8rem; margin-bottom: 4px;">{{ $record->type_label }}</span>
                <div style="font-size: 0.8rem; color: #64748b;">Doc Ref: {{ $record->crm_record_id }}</div>
                <div style="font-size: 0.8rem; color: #64748b;">Date: {{ $record->record_date->format('d M Y') }}</div>
            </div>
        </div>

        <!-- Patient & Doctor Metadata -->
        <div style="background: #f8fafc; border-radius: var(--radius-sm); padding: 18px; font-size: 0.9rem; margin-bottom: 25px;" class="form-grid-2">
            <div>
                <div style="color: #64748b; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">Patient Information</div>
                <strong style="color: #0f172a; font-size: 1.05rem;">{{ $record->patient->name }}</strong>
                <div style="color: #64748b; font-size: 0.85rem;">Phone: {{ $record->patient->phone }}</div>
                @if($record->patient->national_id)
                    <div style="color: #64748b; font-size: 0.85rem;">Emirates ID: {{ $record->patient->national_id }}</div>
                @endif
            </div>

            <div>
                <div style="color: #64748b; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">Attending Physician</div>
                <strong style="color: #0f172a; font-size: 1.05rem;">Dr. {{ $record->doctor?->name ?? 'Clinical Specialist' }}</strong>
                <div style="color: var(--primary); font-size: 0.85rem;">{{ $record->doctor?->title ?? 'Specialist' }}</div>
            </div>
        </div>

        <!-- Document Content -->
        <div style="display: flex; flex-direction: column; gap: 20px; font-size: 0.95rem; line-height: 1.8;">
            @if($record->diagnosis)
                <div>
                    <h4 style="color: #0f172a; font-weight: 800; font-size: 1rem; margin-bottom: 6px;">Clinical Diagnosis & Assessment:</h4>
                    <p style="color: #334155; background: #fff; border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 14px;">
                        {{ $record->diagnosis }}
                    </p>
                </div>
            @endif

            @if($record->prescription_details)
                <div>
                    <h4 style="color: #0f172a; font-weight: 800; font-size: 1rem; margin-bottom: 6px;"><i class="fa-solid fa-pills" style="color: var(--primary);"></i> Prescription & Dosage Instructions:</h4>
                    <div style="white-space: pre-line; color: #334155; background: #f0fdfa; border: 1px solid #ccfbf1; border-radius: var(--radius-sm); padding: 16px; font-family: monospace; font-size: 0.95rem; word-break: break-word;">
                        {{ $record->prescription_details }}
                    </div>
                </div>
            @endif

            @if($record->lab_results)
                <div>
                    <h4 style="color: #0f172a; font-weight: 800; font-size: 1rem; margin-bottom: 6px;"><i class="fa-solid fa-flask" style="color: var(--primary);"></i> Laboratory Results:</h4>
                    <div style="white-space: pre-line; color: #334155; background: #fffbeb; border: 1px solid #fef3c7; border-radius: var(--radius-sm); padding: 16px; font-family: monospace; font-size: 0.95rem; word-break: break-word;">
                        {{ $record->lab_results }}
                    </div>
                </div>
            @endif

            @if($record->doctor_notes)
                <div>
                    <h4 style="color: #0f172a; font-weight: 800; font-size: 1rem; margin-bottom: 6px;">Physician Notes & Recommendations:</h4>
                    <p style="color: #334155; background: #fff; border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 14px;">
                        {{ $record->doctor_notes }}
                    </p>
                </div>
            @endif
        </div>

        <!-- Signature stamp footer -->
        <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 16px; margin-top: 40px; border-top: 1px solid #f1f5f9; padding-top: 20px;">
            <div style="font-size: 0.75rem; color: #94a3b8;">
                Verified Digital Clinical Document • Single Source of Truth CRM
            </div>
            <div style="text-align: center;">
                <div style="border-bottom: 1px solid #0f172a; width: 160px; margin-bottom: 4px; font-family: cursive; font-size: 1.15rem; color: #0f766e;">
                    Dr. {{ $record->doctor?->name }}
                </div>
                <div style="font-size: 0.8rem; font-weight: 700; color: #64748b;">Authorized Signatory</div>
            </div>
        </div>

    </div>
</div>
@endsection
