<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'national_id',
        'date_of_birth',
        'gender',
        'blood_group',
        'address',
        'emergency_contact',
        'preferred_language',
        'otp_code',
        'otp_expires_at',
        'is_phone_verified',
        'crm_patient_id',
        'synced_at',
    ];

    protected $hidden = [
        'otp_code',
        'remember_token',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'otp_expires_at' => 'datetime',
        'is_phone_verified' => 'boolean',
        'synced_at' => 'datetime',
    ];

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class)->orderBy('appointment_datetime', 'desc');
    }

    public function upcomingAppointments(): HasMany
    {
        return $this->hasMany(Appointment::class)
            ->where('appointment_datetime', '>=', now())
            ->whereIn('status', ['confirmed', 'pending', 'rescheduled'])
            ->orderBy('appointment_datetime', 'asc');
    }

    public function pastAppointments(): HasMany
    {
        return $this->hasMany(Appointment::class)
            ->where('appointment_datetime', '<', now())
            ->orderBy('appointment_datetime', 'desc');
    }

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class)->orderBy('record_date', 'desc');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class)->orderBy('invoice_date', 'desc');
    }

    public function waitlists(): HasMany
    {
        return $this->hasMany(AppointmentWaitlist::class);
    }
}
