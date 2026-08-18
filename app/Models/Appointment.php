<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_number',
        'patient_id',
        'doctor_id',
        'branch_id',
        'treatment_id',
        'appointment_datetime',
        'duration_minutes',
        'status',
        'consultation_fee',
        'payment_status',
        'payment_method',
        'patient_notes',
        'doctor_notes',
        'cancellation_reason',
        'rescheduled_from',
        'crm_appointment_id',
        'synced_at',
    ];

    protected $casts = [
        'appointment_datetime' => 'datetime',
        'rescheduled_from' => 'datetime',
        'consultation_fee' => 'decimal:2',
        'duration_minutes' => 'integer',
        'synced_at' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function treatment(): BelongsTo
    {
        return $this->belongsTo(Treatment::class);
    }

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->appointment_datetime->format('M d, Y');
    }

    public function getFormattedTimeAttribute(): string
    {
        return $this->appointment_datetime->format('h:i A');
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'confirmed' => 'badge-success',
            'pending' => 'badge-warning',
            'completed' => 'badge-info',
            'cancelled' => 'badge-danger',
            'rescheduled' => 'badge-primary',
            default => 'badge-secondary',
        };
    }
}
