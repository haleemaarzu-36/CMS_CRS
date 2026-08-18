<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AvailabilitySlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'branch_id',
        'slot_date',
        'start_time',
        'end_time',
        'is_booked',
        'is_emergency',
        'status',
        'crm_slot_id',
        'synced_at',
    ];

    protected $casts = [
        'slot_date' => 'date',
        'is_booked' => 'boolean',
        'is_emergency' => 'boolean',
        'synced_at' => 'datetime',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function getFormattedTimeAttribute(): string
    {
        $start = \Carbon\Carbon::parse($this->start_time)->format('h:i A');
        $end = \Carbon\Carbon::parse($this->end_time)->format('h:i A');
        return "{$start} - {$end}";
    }
}
