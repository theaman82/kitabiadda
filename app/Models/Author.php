<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;
    

    protected $fillable = [
        'name',
        'bio',
        'profile_photo',
        'dob',
        'genre',
        'education',
        'language',
        'status'
    ];

    protected $casts = [
        'genre' => 'array', // This is crucial
        'dob' => 'date'
    ];
}
