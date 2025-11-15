<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Book extends Model
{
    protected $fillable = [
        'sold_by',
        'title',
        'slug',
        'category_id',
        'author_id',
        'edition',
        'publisher_id', // ✅ corrected field name
        'language',
        'total_pages',
        'isbn',
        'description',
        'mrp',
        'price',
        'condition',
        'sku',
        'quantity',
        'height',
        'width',
        'weight',
        'status',
        'primary_image_id', // ✅ for linking with primary image
    ];

    // 🔹 Relations

    // Book belongs to user (seller)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sold_by');
    }

    // Book belongs to category
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Book belongs to author
    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    // Book belongs to publisher
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    // Book has many order items
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // app/Models/Book.php
public function seller()
{
    return $this->belongsTo(User::class, 'sold_by'); 
}


    // Book has many images
    public function images(): HasMany
    {
        return $this->hasMany(Book_images::class);
    }

    // Book has one primary image
  public function primaryImage(): HasOne
    {
        return $this->hasOne(Book_images::class)->where('is_primary', true);
    }

    // 🔹 Casts
    protected $casts = [
        'price' => 'decimal:2',
        'mrp' => 'decimal:2',
        'quantity' => 'integer',
    ];
}
