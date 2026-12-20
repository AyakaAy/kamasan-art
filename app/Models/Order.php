<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'product_id',
        'order_code',
        'product_name',
        'customer_name',
        'whatsapp',
        'province_code',
        'province_name',
        'regency_code',
        'regency_name',
        'district_code',
        'district_name',
        'address_detail',
        'postal_code',
        'quantity',
        'unit_price',
        'order_type',
        'shipping_method',
        'shipping_cost',
        'notes',
        'payment_status',
        'order_status',
        'dp_amount',
        'total_amount',
        'stock_deducted_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'integer',
            'shipping_cost' => 'integer',
            'dp_amount' => 'integer',
            'total_amount' => 'integer',
            'stock_deducted_at' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

}
