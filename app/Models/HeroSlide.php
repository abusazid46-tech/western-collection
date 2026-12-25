<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $fillable = [
        'tag',
        'title',
        'subtitle',
        'image_url',
        'button_text',
        'button_url',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted()
    {
        static::saved(function ($slide) {
            StoreSetting::updateSyncVersion();
        });

        static::deleted(function ($slide) {
            StoreSetting::updateSyncVersion();
        });
    }
}
