<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'subcategory_id',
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
        'quantity',
        'sku',
    ];

    // public function category()
    // {
    //     return $this->belongsTo(Category::class);
    // }

    // public function subcategory()
    // {
    //     return $this->belongsTo(Subcategory::class);
    // }

    // public function author()
    // {
    //     return $this->belongsTo(Author::class);
    // }
}
