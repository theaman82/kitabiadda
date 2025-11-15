<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class CuponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */   public function run(): void
    {
      
    $coupons = [
            [
                'coupon_code' => 'WELCOME10',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'minimum_purchase_amount' => 500,
                'start_date' => now(),
                'expiration_date' => now()->addMonth(),
                'status' => true,
            ],
            [
                'coupon_code' => 'FIRSTORDER',
                'discount_type' => 'fixed',
                'discount_value' => 100,
                'minimum_purchase_amount' => 300,
                'start_date' => now(),
                'expiration_date' => now()->addWeeks(2),
                'status' => true,
            ],
            [
                'coupon_code' => 'SUMMER25',
                'discount_type' => 'percentage',
                'discount_value' => 25,
                'minimum_purchase_amount' => 1000,
                'start_date' => now()->subDays(10),
                'expiration_date' => now()->addDays(20),
                'status' => true,
            ],
            [
                'coupon_code' => 'FREESHIP',
                'discount_type' => 'freeShipping',
                'discount_value' => null,
                'minimum_purchase_amount' => 500,
                'start_date' => now(),
                'expiration_date' => now()->addMonth(),
                'status' => true,
            ],
            [
                'coupon_code' => 'SAVE50',
                'discount_type' => 'fixed',
                'discount_value' => 50,
                'minimum_purchase_amount' => 250,
                'start_date' => now()->subDays(5),
                'expiration_date' => now()->addDays(15),
                'status' => false, // Inactive coupon
            ],
        ];

        foreach ($coupons as $coupon) {
            Coupon::create($coupon);
        }
    }
}
