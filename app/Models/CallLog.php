<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CallLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone_dialed',
        'source_page',
        'user_ip',
        'user_agent',
        'called_at',
    ];

    protected $casts = [
        'called_at' => 'datetime',
    ];
}
