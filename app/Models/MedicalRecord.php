<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_id',
        'record_type',
        'title',
        'record_date',
        'diagnosis',
        'prescription_details',
        'lab_results',
        'doctor_notes',
        'file_path',
        'crm_record_id',
        'synced_at',
    ];

    protected $casts = [
        'record_date' => 'date',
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

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->record_type) {
            'prescription' => __('messages.prescription'),
            'lab_report' => __('messages.lab_report'),
            'medical_report' => __('messages.medical_report'),
            'clinical_note' => __('messages.clinical_note'),
            default => ucfirst(str_replace('_', ' ', $this->record_type)),
        };
    }
}
