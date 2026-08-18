@extends('layouts.admin')

@section('title', 'Patient Record: ' . $patient->name . ' - Arzu Clinic CRM')

@section('content')
<div class="admin-top-bar">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 800; color: #0f172a;">Clinical File: {{ $patient->name }}</h1>
        <p style="color: #64748b;">CRM Master ID: <strong>{{ $patient->crm_patient_id ?: 'LOCAL-' . $patient->id }}</strong> • Phone: {{ $patient->phone }}</p>
    </div>
    <a href="{{ route('admin.patients.index') }}" class="btn btn-outline">
        <i class="fa-solid fa-arrow-left"></i> Back to Directory
    </a>
</div>

<div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 25px;">
    
    <!-- Left Column: Medical Records and Prescriptions -->
    <div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Medical Records, Prescriptions & Labs</h3>
            </div>

            @if($patient->medicalRecords->isNotEmpty())
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    @foreach($patient->medicalRecords as $doc)
                        <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 18px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                                <span class="badge badge-primary">{{ $doc->type_label }}</span>
                                <span style="font-size: 0.8rem; color: #64748b;">{{ $doc->record_date->format('M d, Y') }}</span>
                            </div>
                            <h4 style="font-size: 1.05rem; font-weight: 700; color: #0f172a;">{{ $doc->title }}</h4>
                            <div style="font-size: 0.85rem; color: #475569; margin-top: 6px;">
                                {{ $doc->diagnosis ?: $doc->prescription_details ?: $doc->lab_results }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="color: #64748b; text-align: center; padding: 25px;">No clinical documents uploaded yet.</p>
            @endif
        </div>
    </div>

    <!-- Right Column: Add Clinical Document Form -->
    <div>
        <div class="card">
            <h3 class="card-title" style="margin-bottom: 15px;">Add Prescription / Lab Report</h3>
            
            <form action="{{ route('admin.patients.store_record', $patient->id) }}" method="POST">
                @csrf
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label class="form-label">Document Type</label>
                        <select name="record_type" class="form-control" required>
                            <option value="prescription">Prescription</option>
                            <option value="lab_report">Lab Report</option>
                            <option value="medical_report">Medical Summary</option>
                            <option value="clinical_note">Clinical Note</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Document Title *</label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g. Skin Examination & Prescription">
                    </div>

                    <div>
                        <label class="form-label">Date *</label>
                        <input type="date" name="record_date" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>

                    <div>
                        <label class="form-label">Attending Doctor</label>
                        <select name="doctor_id" class="form-control">
                            <option value="">Select Doctor</option>
                            @foreach($doctors as $doc)
                                <option value="{{ $doc->id }}">Dr. {{ $doc->name_en }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Diagnosis / Assessment</label>
                        <textarea name="diagnosis" rows="2" class="form-control"></textarea>
                    </div>

                    <div>
                        <label class="form-label">Prescription Details / Lab Findings</label>
                        <textarea name="prescription_details" rows="3" class="form-control" placeholder="Dosage, instructions, lab numbers..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="margin-top: 10px;">
                        <i class="fa-solid fa-plus"></i> Save to Patient File
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
