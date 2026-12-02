<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'gender',
        'badge',
        'price',
        'mrp',
        'discount_percent',
        'color',
        'color_hex',
        'sizes',
        'stock',
        'material',
        'fit',
        'occasion',
        'pattern',
        'neck',
        'sleeve',
        'wash_care',
        'short_description',
        'description',
        'manufacturing_details',
        'image',
        'gallery',
        'rating',
        'reviews_count',
        'is_just_in',
        'is_fresh_find',
        'is_best_seller',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'mrp' => 'decimal:2',
            'discount_percent' => 'integer',
            'sizes' => 'array',
            'gallery' => 'array',
            'stock' => 'integer',
            'rating' => 'decimal:1',
            'reviews_count' => 'integer',
            'is_just_in' => 'boolean',
            'is_fresh_find' => 'boolean',
            'is_best_seller' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function getImageUrlAttribute(): string
    {
        return MediaUrl::resolve($this->image);
    }

    /**
     * @return list<string>
     */
    public function getAllImagesAttribute(): array
    {
        $images = [];
        if ($this->image) {
            $images[] = MediaUrl::resolve($this->image);
        }
        foreach (($this->gallery ?? []) as $img) {
            if (is_string($img) && trim($img) !== '') {
                $images[] = MediaUrl::resolve(trim($img));
            }
        }

        return array_values(array_unique($images));
    }

    public function getEffectiveDiscountAttribute(): int
    {
        if ($this->discount_percent > 0) {
            return $this->discount_percent;
        }
        if ((float) $this->mrp > (float) $this->price && (float) $this->mrp > 0) {
            return (int) round((((float) $this->mrp - (float) $this->price) / (float) $this->mrp) * 100);
        }

        return 0;
    }
}
