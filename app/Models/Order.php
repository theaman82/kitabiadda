<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $guarded = [];

    protected $casts = [
        'shipping_address' => 'array',
        'contact' => 'interger',
        'total_amount'    => 'float',
        'total_discount'  => 'float',
        'shipping_charge' => 'float',
        'coupon_discount' => 'float',   // add if column exists
        'created_at'      => 'datetime',
        'updated_at'      => 'datetime',
    ];

     public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    // protected $casts = [
    //     'shipping_address' => 'array',
    //     'created_at' => 'datetime',
    //     'updated_at' => 'datetime',
    // ];
    public function getSubtotalAttribute(): float
    {
        return round(
            ($this->total_amount ?? 0) +
            ($this->total_discount ?? 0) -
            ($this->shipping_charge ?? 0),
            2
        );
    }
    public function getItemsTotalAttribute(): float
    {
        return round($this->book_price - $this->shipping_charge, 2);
    }
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
    
    

}
