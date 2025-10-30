<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $guarded = [
    ];

    // public function category()
    // {
    //     return $this->belongsTo(Category::class);
    // }

    // public function subcategory()
    // {
    //     return $this->belongsTo(Subcategory::class);
    // }

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function publisher()
{
    return $this->belongsTo(Publisher::class);
}

public function category(){
    return $this->belongsTo(Category::class,'category_id');
}

public function images(){
    return $this->belongsTo(Book_images::class,'book_id');
}

public function primaryImage()
{
    return $this->hasOne(Book_images::class, 'book_id')->where('is_primary', true);
}



}
