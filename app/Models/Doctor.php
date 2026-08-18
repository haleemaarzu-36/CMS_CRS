<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'name_en',
        'name_ar',
        'slug',
        'title_en',
        'title_ar',
        'photo',
        'bio_en',
        'bio_ar',
        'qualifications_en',
        'qualifications_ar',
        'certifications_en',
        'certifications_ar',
        'experience_years',
        'consultation_fee',
        'rating',
        'reviews_count',
        'is_available',
        'is_featured',
        'crm_doctor_id',
        'synced_at',
    ];

    protected $casts = [
        'experience_years' => 'integer',
        'consultation_fee' => 'decimal:2',
        'rating' => 'decimal:2',
        'reviews_count' => 'integer',
        'is_available' => 'boolean',
        'is_featured' => 'boolean',
        'synced_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function ($doctor) {
            if (empty($doctor->slug)) {
                $doctor->slug = \Illuminate\Support\Str::slug($doctor->name_en) . '-' . rand(100, 999);
            }
        });
    }

    public function getNameAttribute(): string
    {
        return app()->getLocale() === 'ar' ? ($this->name_ar ?: $this->name_en) : ($this->name_en ?: $this->name_ar);
    }

    public function getTitleAttribute(): string
    {
        return app()->getLocale() === 'ar' ? ($this->title_ar ?: $this->title_en) : ($this->title_en ?: $this->title_ar);
    }

    public function getBioAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? ($this->bio_ar ?: $this->bio_en) : ($this->bio_en ?: $this->bio_ar);
    }

    public function getQualificationsAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? ($this->qualifications_ar ?: $this->qualifications_en) : ($this->qualifications_en ?: $this->qualifications_ar);
    }

    public function getCertificationsAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? ($this->certifications_ar ?: $this->certifications_en) : ($this->certifications_en ?: $this->certifications_ar);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function specializations(): BelongsToMany
    {
        return $this->belongsToMany(Specialization::class, 'doctor_specializations');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(DoctorSchedule::class);
    }

    public function availabilitySlots(): HasMany
    {
        return $this->hasMany(AvailabilitySlot::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }
}
