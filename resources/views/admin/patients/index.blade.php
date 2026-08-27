@extends('layouts.admin')

@section('title', 'Patient Directory - Arzu Clinic CRM')

@section('content')
<div class="admin-top-bar">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 800; color: #0f172a;">Patient Directory & Files</h1>
        <p style="color: #64748b;">Centralized medical records, OTP verification status, and CRM IDs.</p>
    </div>
</div>

<div class="card" style="margin-bottom: 25px;">
    <form action="{{ route('admin.patients.index') }}" method="GET" style="display: flex; gap: 12px; flex-wrap: wrap;">
        <input type="text" name="q" value="{{ $search }}" class="form-control" style="flex: 1; min-width: 200px;" placeholder="Search patient name, phone, national ID, or email...">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
        @if($search)
            <a href="{{ route('admin.patients.index') }}" class="btn btn-outline">Clear</a>
        @endif
    </form>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Patient Name</th>
                    <th>Phone (Verified)</th>
                    <th>CRM Patient Ref</th>
                    <th>Appointments</th>
                    <th>Documents</th>
                    <th>Invoices</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patients as $p)
                    <tr>
                        <td>
                            <strong style="color: #0f172a;">{{ $p->name }}</strong>
                            <div style="font-size: 0.75rem; color: #64748b;">{{ $p->email ?: 'No email registered' }}</div>
                        </td>
                        <td>
                            <span>{{ $p->phone }}</span>
                            @if($p->is_phone_verified)
                                <i class="fa-solid fa-circle-check" style="color: #10b981; font-size: 0.8rem; margin-left: 4px;" title="Phone Verified via OTP"></i>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-primary">{{ $p->crm_patient_id ?: 'LOCAL-' . $p->id }}</span>
                        </td>
                        <td>{{ $p->appointments_count }}</td>
                        <td>{{ $p->medical_records_count }}</td>
                        <td>{{ $p->invoices_count }}</td>
                        <td style="text-align: right;">
                            <a href="{{ route('admin.patients.show', $p->id) }}" class="btn btn-outline btn-sm">
                                <i class="fa-solid fa-folder-open"></i> Clinical File
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #64748b;">
                            No patients found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 15px;">
        {{ $patients->withQueryString()->links() }}
    </div>
</div>
@endsection
