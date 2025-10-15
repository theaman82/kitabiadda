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
                'discount_value' => 10.00,
                'minimum_purchase_amount' => 500.00,
                'start_date' => Carbon::now()->subDays(5),
                'expiration_date' => Carbon::now()->addDays(30),
                'status' => true,
            ],
            [
                'coupon_code' => 'SAVE25',
                'discount_type' => 'fixed',
                'discount_value' => 25.00,
                'minimum_purchase_amount' => 1000.00,
                'start_date' => Carbon::now(),
                'expiration_date' => Carbon::now()->addDays(60),
                'status' => true,
            ],
            [
                'coupon_code' => 'FREESHIP',
                'discount_type' => 'freeShipping',
                'discount_value' => null,
                'minimum_purchase_amount' => 800.00,
                'start_date' => Carbon::now()->subDays(10),
                'expiration_date' => Carbon::now()->addDays(45),
                'status' => true,
            ],
            [
                'coupon_code' => 'SUMMER20',
                'discount_type' => 'percentage',
                'discount_value' => 20.00,
                'minimum_purchase_amount' => 1500.00,
                'start_date' => Carbon::now(),
                'expiration_date' => Carbon::now()->addDays(90),
                'status' => true,
            ],
            [
                'coupon_code' => 'FLAT50',
                'discount_type' => 'fixed',
                'discount_value' => 50.00,
                'minimum_purchase_amount' => 2000.00,
                'start_date' => Carbon::now(),
                'expiration_date' => Carbon::now()->addDays(15),
                'status' => true,
            ],
            [
                'coupon_code' => 'NEWUSER15',
                'discount_type' => 'percentage',
                'discount_value' => 15.00,
                'minimum_purchase_amount' => 300.00,
                'start_date' => Carbon::now()->subDays(2),
                'expiration_date' => Carbon::now()->addDays(365),
                'status' => true,
            ],
            [
                'coupon_code' => 'SHIPFREE50',
                'discount_type' => 'freeShipping',
                'discount_value' => null,
                'minimum_purchase_amount' => 500.00,
                'start_date' => Carbon::now(),
                'expiration_date' => Carbon::now()->addDays(7),
                'status' => true,
            ],
            [
                'coupon_code' => 'WINTER30',
                'discount_type' => 'percentage',
                'discount_value' => 30.00,
                'minimum_purchase_amount' => 2500.00,
                'start_date' => Carbon::now()->addDays(10),
                'expiration_date' => Carbon::now()->addDays(120),
                'status' => false,
            ],
            [
                'coupon_code' => 'FLAT100',
                'discount_type' => 'fixed',
                'discount_value' => 100.00,
                'minimum_purchase_amount' => 3000.00,
                'start_date' => Carbon::now(),
                'expiration_date' => Carbon::now()->addDays(30),
                'status' => true,
            ],
            [
                'coupon_code' => 'EXPIREDTEST',
                'discount_type' => 'percentage',
                'discount_value' => 10.00,
                'minimum_purchase_amount' => 100.00,
                'start_date' => Carbon::now()->subDays(60),
                'expiration_date' => Carbon::now()->subDays(1),
                'status' => true,
            ]
        ];

        foreach ($coupons as $couponData) {
            Coupon::create($couponData);
        }
    }
}
