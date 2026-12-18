<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'city',
        'state',
        'pincode',
        'payment_method',
        'payment_reference',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'payment_status',
        'delivery_method',
        'courier_provider',
        'shiprocket_order_id',
        'shiprocket_shipment_id',
        'awb_code',
        'tracking_url',
        'status',
        'is_seen_by_admin',
        'subtotal',
        'discount_amount',
        'shipping_amount',
        'total_amount',
        'coupon_code',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_seen_by_admin' => 'boolean',
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'shipping_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
