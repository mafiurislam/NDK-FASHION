<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'badge_text',
        'cta_text',
        'link_url',
        'image_desktop',
        'image_mobile',
        'placement',
        'meta',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getDesktopImageUrlAttribute(): string
    {
        return MediaUrl::resolve($this->image_desktop);
    }

    public function getMobileImageUrlAttribute(): string
    {
        return MediaUrl::resolve($this->image_mobile ?: $this->image_desktop);
    }
}
