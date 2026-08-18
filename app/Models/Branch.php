<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_en',
        'name_ar',
        'slug',
        'city',
        'address_en',
        'address_ar',
        'phone',
        'email',
        'latitude',
        'longitude',
        'opening_hours_en',
        'opening_hours_ar',
        'is_active',
        'crm_branch_id',
        'synced_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
        'synced_at' => 'datetime',
    ];

    public function getNameAttribute(): string
    {
        return app()->getLocale() === 'ar' ? ($this->name_ar ?: $this->name_en) : ($this->name_en ?: $this->name_ar);
    }

    public function getAddressAttribute(): string
    {
        return app()->getLocale() === 'ar' ? ($this->address_ar ?: $this->address_en) : ($this->address_en ?: $this->address_ar);
    }

    public function getOpeningHoursAttribute(): string
    {
        return app()->getLocale() === 'ar' ? ($this->opening_hours_ar ?: $this->opening_hours_en) : ($this->opening_hours_en ?: $this->opening_hours_ar);
    }

    public function doctors(): HasMany
    {
        return $this->hasMany(Doctor::class);
    }

    public function availabilitySlots(): HasMany
    {
        return $this->hasMany(AvailabilitySlot::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
