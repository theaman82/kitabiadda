<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BookVariant extends Model
{
    protected $guarded = [];
       public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Get the order items for the book variant
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'book_variant_id');
    }

    /**
     * Get the seller that owns this variant
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sold_by');
    }
    
    
}
