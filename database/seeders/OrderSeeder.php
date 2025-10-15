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
        // Get existing users, addresses, and coupons
        $users = User::limit(5)->get();
        $addresses = Address::limit(7)->get();
        $coupons = Coupon::where('status', true)->limit(5)->get();

        $orders = [
            [
                'user_id' => $users[0]->id,
                'address_id' => $addresses[0]->id,
                'order_number' => 'ORD-' . Carbon::now()->format('Ymd') . '-001',
                'total_amount' => 1250.00,
                'total_discount' => 125.00,
                'shipping_charge' => 50.00,
                'shipping_address' => json_encode([
                    'full_name' => 'John Doe',
                    'contact' => '+1234567890',
                    'street' => '123 Main Street',
                    'city' => 'New York',
                    'state' => 'New York',
                    'pincode' => '100001'
                ]),
                'coupon_id' => $coupons[0]->id ?? null,
                'coupon_discount' => '10%',
                'status' => 'completed',
                'is_ordered' => true,
                'created_at' => Carbon::now()->subDays(5)
            ],
            [
                'user_id' => $users[1]->id,
                'address_id' => $addresses[1]->id,
                'order_number' => 'ORD-' . Carbon::now()->format('Ymd') . '-002',
                'total_amount' => 850.00,
                'total_discount' => 0.00,
                'shipping_charge' => 0.00,
                'shipping_address' => json_encode([
                    'full_name' => 'Jane Smith',
                    'contact' => '+1122334455',
                    'street' => '789 Oak Road',
                    'city' => 'Los Angeles',
                    'state' => 'California',
                    'pincode' => '900001'
                ]),
                'coupon_id' => $coupons[1]->id ?? null,
                'coupon_discount' => 'Free Shipping',
                'status' => 'processing',
                'is_ordered' => true,
                'created_at' => Carbon::now()->subDays(3)
            ],
            [
                'user_id' => $users[2]->id,
                'address_id' => $addresses[2]->id,
                'order_number' => 'ORD-' . Carbon::now()->format('Ymd') . '-003',
                'total_amount' => 2200.00,
                'total_discount' => 100.00,
                'shipping_charge' => 75.00,
                'shipping_address' => json_encode([
                    'full_name' => 'Robert Johnson',
                    'contact' => '+9988776655',
                    'street' => '321 Pine Lane',
                    'city' => 'Chicago',
                    'state' => 'Illinois',
                    'pincode' => '600001'
                ]),
                'coupon_id' => $coupons[2]->id ?? null,
                'coupon_discount' => '₹100',
                'status' => 'pending',
                'is_ordered' => true,
                'created_at' => Carbon::now()->subDays(1)
            ],
            [
                'user_id' => $users[3]->id,
                'address_id' => $addresses[3]->id,
                'order_number' => 'ORD-' . Carbon::now()->format('Ymd') . '-004',
                'total_amount' => 750.00,
                'total_discount' => 0.00,
                'shipping_charge' => 40.00,
                'shipping_address' => json_encode([
                    'full_name' => 'Sarah Wilson',
                    'contact' => '+4455667788',
                    'street' => '987 Maple Street',
                    'city' => 'Houston',
                    'state' => 'Texas',
                    'pincode' => '770001'
                ]),
                'coupon_id' => null,
                'coupon_discount' => null,
                'status' => 'canceled',
                'is_ordered' => false,
                'created_at' => Carbon::now()->subDays(2)
            ],
            [
                'user_id' => $users[4]->id ?? $users[0]->id,
                'address_id' => $addresses[4]->id ?? $addresses[0]->id,
                'order_number' => 'ORD-' . Carbon::now()->format('Ymd') . '-005',
                'total_amount' => 1800.00,
                'total_discount' => 270.00,
                'shipping_charge' => 60.00,
                'shipping_address' => json_encode([
                    'full_name' => 'Michael Brown',
                    'contact' => '+3344556677',
                    'street' => '147 Cedar Avenue',
                    'city' => 'Phoenix',
                    'state' => 'Arizona',
                    'pincode' => '850001'
                ]),
                'coupon_id' => $coupons[3]->id ?? null,
                'coupon_discount' => '15%',
                'status' => 'completed',
                'is_ordered' => true,
                'created_at' => Carbon::now()->subDays(7)
            ],
            [
                'user_id' => $users[0]->id,
                'address_id' => $addresses[5]->id ?? $addresses[0]->id,
                'order_number' => 'ORD-' . Carbon::now()->format('Ymd') . '-006',
                'total_amount' => 3200.00,
                'total_discount' => 50.00,
                'shipping_charge' => 0.00,
                'shipping_address' => json_encode([
                    'full_name' => 'John Doe',
                    'contact' => '+1234567890',
                    'street' => '456 Office Avenue',
                    'city' => 'New York',
                    'state' => 'New York',
                    'pincode' => '100002'
                ]),
                'coupon_id' => $coupons[4]->id ?? null,
                'coupon_discount' => 'Free Shipping + ₹50',
                'status' => 'processing',
                'is_ordered' => true,
                'created_at' => Carbon::now()->subHours(12)
            ],
            [
                'user_id' => $users[1]->id,
                'address_id' => $addresses[6]->id ?? $addresses[1]->id,
                'order_number' => 'ORD-' . Carbon::now()->format('Ymd') . '-007',
                'total_amount' => 950.00,
                'total_discount' => 0.00,
                'shipping_charge' => 50.00,
                'shipping_address' => json_encode([
                    'full_name' => 'Jane Smith',
                    'contact' => '+1122334455',
                    'street' => '789 Oak Road',
                    'city' => 'Los Angeles',
                    'state' => 'California',
                    'pincode' => '900001'
                ]),
                'coupon_id' => null,
                'coupon_discount' => null,
                'status' => 'pending',
                'is_ordered' => true,
                'created_at' => Carbon::now()->subHours(6)
            ]
        ];

        foreach ($orders as $orderData) {
            Order::create($orderData);
        }
    }
    
}
