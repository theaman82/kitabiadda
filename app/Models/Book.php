<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model
{
    protected $fillable = [
        'sold_by',
        'title',
        'slug',
        'category_id',
        'author_id',
        'edition',
        'publisher',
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
        'status'
    ];

    // Relationship with the user who is selling the book
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sold_by');
    }

    // Relationship with category
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Relationship with author
    public function author(): BelongsTo

    {
        return $this->belongsTo(Author::class);
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }  
    protected $casts = [
        'price' => 'decimal:2',
        'mrp' => 'decimal:2',
        'quantity' => 'integer',
    ];
    public function primaryImage(): BelongsTo
    {
        return $this->belongsTo(Book_images::class, 'primary_image_id');
    }
}
