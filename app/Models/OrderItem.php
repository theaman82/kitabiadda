<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'book_id',
        'quantity',
        'book_title',
        'book_price',
        'book_discount',
        'subtotal',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function bookVariant(): BelongsTo
    {
        return $this->belongsTo(BookVariant::class, 'book_variant_id');
    }

    public function orderItems()
    {
        return $this->hasManyThrough(
            OrderItem::class,
            Book::class,
            'id', // Foreign key on books table
            'book_id', // Foreign key on order_items table
            'book_id', // Local key on book_variants table
            'id' // Local key on books table
        );
    }
  

    // This gets the book variants for this order item
    public function bookVariants()
    {
        return $this->hasMany(BookVariant::class, 'book_id', 'book_id');
    }
}
