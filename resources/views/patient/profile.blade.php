@extends('layouts.patient')

@section('title', __('messages.my_profile') . ' - ' . __('messages.brand_name'))

@section('content')
<div class="portal-top-bar">
    <div class="portal-top-title">
        <h1>{{ __('messages.my_profile') }}</h1>
        <p style="color: #64748b;">Manage contact details and communication preferences synchronized with CRM.</p>
    </div>
</div>

<div class="card" style="max-width: 800px;">
    <form action="{{ route('patient.profile.update') }}" method="POST">
        @csrf
        
        <div style="display: flex; flex-direction: column; gap: 18px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                <div>
                    <label class="form-label">{{ __('messages.patient_full_name') }} *</label>
                    <input type="text" name="name" class="bar-input" value="{{ old('name', $patient->name) }}" required style="width: 100%;">
                </div>
                <div>
                    <label class="form-label">{{ __('messages.patient_phone') }}</label>
                    <input type="text" class="bar-input" value="{{ $patient->phone }}" disabled style="width: 100%; background: #f1f5f9;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                <div>
                    <label class="form-label">{{ __('messages.patient_email') }}</label>
                    <input type="email" name="email" class="bar-input" value="{{ old('email', $patient->email) }}" style="width: 100%;">
                </div>
                <div>
                    <label class="form-label">Emirates ID / National ID</label>
                    <input type="text" name="national_id" class="bar-input" value="{{ old('national_id', $patient->national_id) }}" placeholder="784-XXXX-XXXXXXX-X" style="width: 100%;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 18px;">
                <div>
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="bar-input" value="{{ old('date_of_birth', $patient->date_of_birth?->format('Y-m-d')) }}" style="width: 100%;">
                </div>
                <div>
                    <label class="form-label">Gender</label>
                    <select name="gender" class="bar-select" style="width: 100%;">
                        <option value="">Select Gender</option>
                        <option value="female" {{ $patient->gender === 'female' ? 'selected' : '' }}>Female</option>
                        <option value="male" {{ $patient->gender === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="other" {{ $patient->gender === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Blood Group</label>
                    <input type="text" name="blood_group" class="bar-input" value="{{ old('blood_group', $patient->blood_group) }}" placeholder="e.g. O+, A+" style="width: 100%;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                <div>
                    <label class="form-label">Emergency Contact Phone</label>
                    <input type="text" name="emergency_contact" class="bar-input" value="{{ old('emergency_contact', $patient->emergency_contact) }}" placeholder="+971 50 ..." style="width: 100%;">
                </div>
                <div>
                    <label class="form-label">Preferred Language</label>
                    <select name="preferred_language" class="bar-select" style="width: 100%;">
                        <option value="en" {{ $patient->preferred_language === 'en' ? 'selected' : '' }}>English</option>
                        <option value="ar" {{ $patient->preferred_language === 'ar' ? 'selected' : '' }}>العربية (Arabic)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="form-label">Residential Address</label>
                <textarea name="address" rows="2" class="bar-input" style="width: 100%;">{{ old('address', $patient->address) }}</textarea>
            </div>

            <div style="margin-top: 10px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">
                    <i class="fa-solid fa-floppy-disk"></i> {{ __('messages.save') }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
