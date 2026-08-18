@extends('layouts.admin')

@section('title', 'Add New Doctor - Arzu Clinic CRM')

@section('content')
<div class="admin-top-bar">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 800; color: #0f172a;">Add New Doctor</h1>
        <p style="color: #64748b;">Create doctor profile and link to clinic CRM database.</p>
    </div>
    <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline">
        <i class="fa-solid fa-arrow-left"></i> Back to Roster
    </a>
</div>

<div class="card" style="max-width: 850px;">
    <form action="{{ route('admin.doctors.store') }}" method="POST">
        @csrf

        <div style="display: flex; flex-direction: column; gap: 18px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                <div class="form-group">
                    <label class="form-label">Doctor Name (English) *</label>
                    <input type="text" name="name_en" class="form-control" required placeholder="e.g. Dr. Layla Al-Mansoor">
                </div>
                <div class="form-group">
                    <label class="form-label">Doctor Name (Arabic) *</label>
                    <input type="text" name="name_ar" class="form-control" required placeholder="e.g. د. ليلى المنصور">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                <div class="form-group">
                    <label class="form-label">Professional Title (English) *</label>
                    <input type="text" name="title_en" class="form-control" required value="Specialist Aesthetic Physician">
                </div>
                <div class="form-group">
                    <label class="form-label">Professional Title (Arabic) *</label>
                    <input type="text" name="title_ar" class="form-control" required value="طبيبة أخصائية في الطب التجميلي">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 18px;">
                <div class="form-group">
                    <label class="form-label">Branch *</label>
                    <select name="branch_id" class="form-control" required>
                        @foreach($branches as $br)
                            <option value="{{ $br->id }}">{{ $br->name_en }} ({{ $br->city }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Experience (Years) *</label>
                    <input type="number" name="experience_years" class="form-control" required value="8">
                </div>
                <div class="form-group">
                    <label class="form-label">Consultation Fee (AED) *</label>
                    <input type="number" step="0.01" name="consultation_fee" class="form-control" required value="250.00">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Specializations *</label>
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    @foreach($specializations as $spec)
                        <label style="display: flex; align-items: center; gap: 6px; font-size: 0.85rem; background: #f8fafc; padding: 6px 12px; border: 1px solid var(--border); border-radius: 6px;">
                            <input type="checkbox" name="specialization_ids[]" value="{{ $spec->id }}">
                            <span>{{ $spec->name_en }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                <div class="form-group">
                    <label class="form-label">Biography (English)</label>
                    <textarea name="bio_en" rows="3" class="form-control"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Biography (Arabic)</label>
                    <textarea name="bio_ar" rows="3" class="form-control"></textarea>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                <div class="form-group">
                    <label class="form-label">Qualifications (English)</label>
                    <input type="text" name="qualifications_en" class="form-control" placeholder="MBBS, MD Dermatology">
                </div>
                <div class="form-group">
                    <label class="form-label">Qualifications (Arabic)</label>
                    <input type="text" name="qualifications_ar" class="form-control" placeholder="بكالوريوس طب وجراحة، ماجستير جلدية">
                </div>
            </div>

            <div style="display: flex; gap: 20px; margin-top: 10px;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; font-weight: 600;">
                    <input type="checkbox" name="is_featured" value="1" checked> Feature on Homepage
                </label>
                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; font-weight: 600;">
                    <input type="checkbox" name="is_available" value="1" checked> Active & Available for Booking
                </label>
            </div>

            <div style="margin-top: 15px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 28px;">
                    <i class="fa-solid fa-floppy-disk"></i> Save Doctor & Sync Initial Schedule
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
