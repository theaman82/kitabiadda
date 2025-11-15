<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {  
        $addresses = Address::all();
        // Get active coupons (status = true)
        $coupons = Coupon::where('status', true)
                        ->where('start_date', '<=', now())
                        ->where('expiration_date', '>=', now())
                        ->get();

        $statuses = ['pending', 'processing', 'completed', 'canceled'];

        for ($i = 0; $i < 20; $i++) {
            $address = $addresses->where('user_id', 4)->first();
            $coupon = rand(0, 1) ? $coupons->random() : null;

            // Calculate coupon discount based on coupon type
            $couponDiscount = null;
            if ($coupon) {
                if ($coupon->discount_type === 'percentage') {
                    $couponDiscount = ($coupon->discount_value / 100) * rand(500, 2000);
                } elseif ($coupon->discount_type === 'fixed') {
                    $couponDiscount = $coupon->discount_value;
                } else {
                    $couponDiscount = 0; // freeShipping - discount will be applied to shipping
                }
            }

            Order::create([
                'user_id' =>4,
                'address_id' => $address->id,
                'order_number' => 'ORD-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'total_amount' => rand(500, 5000),
                'total_discount' => rand(50, 500),
                'shipping_charge' => $coupon && $coupon->discount_type === 'freeShipping' ? 0 : rand(0, 100),
                'shipping_address' => json_encode([
                    'street' => $address->street_address,
                    'city' => $address->city,
                    'state' => $address->state,
                    'country' => $address->country,
                    'postal_code' => $address->postal_code,
                ]),
                'coupon_id' => $coupon?->id,
                'coupon_discount' => $couponDiscount,
                'status' => $statuses[array_rand($statuses)],
                'is_ordered' => true,
                'created_at' => now()->subDays(rand(0, 30)),
            ]);
        }
    }
    
}
