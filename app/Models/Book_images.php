<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Book_images extends Model
{
    protected $guarded = [];

    public function book()
{
    return $this->belongsTo(Book::class, 'book_id');
}

   protected $fillable = [
        'book_id',
        'image_path',
        'is_primary',
    ];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
    public function images(): HasMany
{
    return $this->hasMany(Book_images::class);
}

public function primaryImage(): BelongsTo
{
    return $this->belongsTo(Book_images::class, 'primary_image_id');
}
}
