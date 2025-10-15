<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PaymentSeeder extends Seeder
{  public function run(): void
    {
        $orders = Order::all();

        if ($orders->isEmpty()) {
            $this->command->info('No orders found. Please run OrderSeeder first.');
            return;
        }

        $payments = [
            // Paid payments
            [
                'order_id' => $orders[0]->id,
                'payment_method' => 'card',
                'currency' => 'INR',
                'amount' => 1175.00, // 1250 - 125 + 50
                'payment_status' => 'paid',
                'payment_date' => Carbon::now()->subDays(5)->addMinutes(15),
                'razorpay_payment_id' => 'pay_' . strtoupper(bin2hex(random_bytes(8))),
                'razorpay_order_id' => 'order_' . strtoupper(bin2hex(random_bytes(8))),
                'razorpay_signature' => bin2hex(random_bytes(32)),
                'notes' => 'Payment completed via Credit Card',
            ],
            [
                'order_id' => $orders[1]->id,
                'payment_method' => 'upi',
                'currency' => 'INR',
                'amount' => 850.00, // 850 + 0 shipping (free shipping)
                'payment_status' => 'paid',
                'payment_date' => Carbon::now()->subDays(3)->addMinutes(8),
                'razorpay_payment_id' => 'pay_' . strtoupper(bin2hex(random_bytes(8))),
                'razorpay_order_id' => 'order_' . strtoupper(bin2hex(random_bytes(8))),
                'razorpay_signature' => bin2hex(random_bytes(32)),
                'notes' => 'UPI payment successful',
            ],
            [
                'order_id' => $orders[4]->id,
                'payment_method' => 'netbanking',
                'currency' => 'INR',
                'amount' => 1590.00, // 1800 - 270 + 60
                'payment_status' => 'paid',
                'payment_date' => Carbon::now()->subDays(7)->addMinutes(20),
                'razorpay_payment_id' => 'pay_' . strtoupper(bin2hex(random_bytes(8))),
                'razorpay_order_id' => 'order_' . strtoupper(bin2hex(random_bytes(8))),
                'razorpay_signature' => bin2hex(random_bytes(32)),
                'notes' => 'Net banking transaction completed',
            ],

            // Pending payments
            [
                'order_id' => $orders[2]->id,
                'payment_method' => 'card',
                'currency' => 'INR',
                'amount' => 2175.00, // 2200 - 100 + 75
                'payment_status' => 'pending',
                'payment_date' => null,
                'razorpay_payment_id' => null,
                'razorpay_order_id' => 'order_' . strtoupper(bin2hex(random_bytes(8))),
                'razorpay_signature' => null,
                'notes' => 'Payment initiated, awaiting 3D Secure authentication',
            ],
            [
                'order_id' => $orders[6]->id,
                'payment_method' => 'wallet',
                'currency' => 'INR',
                'amount' => 1000.00, // 950 + 50
                'payment_status' => 'pending',
                'payment_date' => null,
                'razorpay_payment_id' => null,
                'razorpay_order_id' => 'order_' . strtoupper(bin2hex(random_bytes(8))),
                'razorpay_signature' => null,
                'notes' => 'Payment processing via Paytm Wallet',
            ],

            // Failed payment
            [
                'order_id' => $orders[3]->id,
                'payment_method' => 'card',
                'currency' => 'INR',
                'amount' => 790.00, // 750 + 40
                'payment_status' => 'failed',
                'payment_date' => null,
                'razorpay_payment_id' => null,
                'razorpay_order_id' => 'order_' . strtoupper(bin2hex(random_bytes(8))),
                'razorpay_signature' => null,
                'notes' => 'Payment declined by bank - Insufficient funds',
            ],

            // Refunded payment
            [
                'order_id' => $orders[0]->id,
                'payment_method' => 'card',
                'currency' => 'INR',
                'amount' => 1175.00,
                'payment_status' => 'refunded',
                'payment_date' => Carbon::now()->subDays(5)->addMinutes(15),
                'razorpay_payment_id' => 'pay_' . strtoupper(bin2hex(random_bytes(8))),
                'razorpay_order_id' => 'order_' . strtoupper(bin2hex(random_bytes(8))),
                'razorpay_signature' => bin2hex(random_bytes(32)),
                'notes' => 'Full refund processed for order cancellation',
            ],
        ];

        foreach ($payments as $paymentData) {
            Payment::create($paymentData);
        }
    }
    
}
