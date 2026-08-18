<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'locale',
        'title_en',
        'title_ar',
        'content_en',
        'content_ar',
        'image',
        'metadata',
        'is_active',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_active' => 'boolean',
    ];

    public function getTitleAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? ($this->title_ar ?: $this->title_en) : ($this->title_en ?: $this->title_ar);
    }

    public function getContentAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? ($this->content_ar ?: $this->content_en) : ($this->content_en ?: $this->content_ar);
    }

    public static function getByKey(string $key, ?string $fallback = null): ?string
    {
        $item = static::where('key', $key)->where('is_active', true)->first();
        if (!$item) return $fallback;
        return $item->content ?? $fallback;
    }
}
