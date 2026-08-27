@extends('layouts.admin')

@section('title', 'Doctor Management - Arzu Clinic CRM')

@section('content')
<div class="admin-top-bar">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 800; color: #0f172a;">Doctor & Specialist Roster</h1>
        <p style="color: #64748b;">Manage physician profiles, branches, qualifications, and sync CRM schedules.</p>
    </div>
    <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-user-plus"></i> Add New Doctor
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Doctor</th>
                    <th>Specialization & Title</th>
                    <th>Branch</th>
                    <th>Fee</th>
                    <th>Rating</th>
                    <th>CRM Sync Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($doctors as $doc)
                    <tr>
                        <td>
                            <strong style="color: #0f172a; font-size: 0.95rem;">{{ $doc->name_en }}</strong>
                            <div style="font-size: 0.8rem; color: #64748b;">{{ $doc->name_ar }}</div>
                        </td>
                        <td>
                            <div style="color: var(--primary); font-weight: 600;">{{ $doc->title_en }}</div>
                            <div style="font-size: 0.75rem; color: #64748b;">
                                {{ $doc->specializations->pluck('name_en')->join(', ') }}
                            </div>
                        </td>
                        <td>{{ $doc->branch?->name_en }}</td>
                        <td style="font-weight: 700;">AED {{ number_format($doc->consultation_fee, 2) }}</td>
                        <td><i class="fa-solid fa-star" style="color: #f59e0b;"></i> {{ $doc->rating }}</td>
                        <td>
                            <span class="badge badge-primary">
                                <i class="fa-solid fa-link"></i> {{ $doc->crm_doctor_id }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 6px; justify-content: flex-end; flex-wrap: wrap;">
                                <form action="{{ route('admin.doctors.sync_schedule', $doc->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline btn-sm" title="Sync Slots from CRM">
                                        <i class="fa-solid fa-rotate"></i> Sync Slots
                                    </button>
                                </form>
                                <a href="{{ route('admin.doctors.edit', $doc->id) }}" class="btn btn-outline btn-sm">
                                    <i class="fa-regular fa-pen-to-square"></i> Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top: 15px;">
        {{ $doctors->links() }}
    </div>
</div>
@endsection
