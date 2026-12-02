<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'title',
        'description',
        'discount_type',
        'discount_value',
        'min_order_amount',
        'max_discount',
        'usage_limit',
        'used_count',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'max_discount' => 'decimal:2',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'expires_at' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function calculateDiscount(float $subtotal): float
    {
        if (! $this->is_active) {
            return 0.0;
        }
        if ($this->expires_at && $this->expires_at->isPast()) {
            return 0.0;
        }
        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return 0.0;
        }
        if ($subtotal < (float) $this->min_order_amount) {
            return 0.0;
        }

        if ($this->discount_type === 'percent') {
            $discount = ($subtotal * (float) $this->discount_value) / 100.0;
            if ($this->max_discount !== null && $discount > (float) $this->max_discount) {
                $discount = (float) $this->max_discount;
            }

            return round($discount, 2);
        }

        return round(min((float) $this->discount_value, $subtotal), 2);
    }
}
