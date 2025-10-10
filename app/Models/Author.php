<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
     protected $fillable = [
        'name', 'bio', 'profile_photo', 'dob', 'genre', 'education', 'language', 'status'
    ];
}
