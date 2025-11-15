<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Book extends Model
{    protected $fillable = [
        'title', 'sold_by', 'slug', 'category_id', 'edition', 
        'publisher_id', 'language', 'total_pages', 'isbn', 
        'description', 'height', 'width', 'weight', 'status'
    ];

      // Book has many variants
    public function variants(): HasMany
    {
        return $this->hasMany(BookVariant::class);
    }

    // 🔹 Relations

    // Book belongs to user (seller)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sold_by');
    }
    public function bookVariants()
{
    return $this->hasMany(BookVariant::class);
}

public function orderItems()
{
    return $this->hasMany(OrderItem::class);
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
  public function authors()
    {
        return $this->belongsToMany(Author::class, 'book_authors');
    }

    // Book belongs to publisher
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    

    // app/Models/Book.php
// public function seller()
// {
//     return $this->belongsTo(User::class, 'sold_by'); 
// }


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
