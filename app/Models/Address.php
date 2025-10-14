<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'user_id',
        'full_name',
        'contact',
        'alt_contact',
        'pincode',
        'landmark',
        'street',
        'area',
        'city',
        'state',
        'address_type',
        'status',
    ];
    

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
