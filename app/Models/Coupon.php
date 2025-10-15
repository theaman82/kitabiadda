<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $guarded = [];


     public function canBeDeleted(): bool
    {
        return $this->orders_count === 0;
    }
}
