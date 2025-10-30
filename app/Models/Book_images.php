<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book_images extends Model
{
    protected $guarded = [];

    public function book()
{
    return $this->belongsTo(Book::class, 'book_id');
}

}
