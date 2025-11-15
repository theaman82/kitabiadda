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
        $paymentMethods = ['card', 'upi', 'netbanking', 'wallet'];
        $statuses = ['pending', 'paid', 'failed', 'refunded'];

        foreach ($orders as $order) {
            $status = $statuses[array_rand($statuses)];
            
            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'currency' => 'INR',
                'amount' => $order->total_amount,
                'payment_status' => $status,
                'payment_date' => $status === 'paid' ? $order->created_at : null,
                'razorpay_payment_id' => $status === 'paid' ? 'pay_' . 345678 : null,
                'razorpay_order_id' => 'order_' . 1224533,
                'razorpay_signature' => $status === 'paid' ? 3456789: null,
                'notes' => $status === 'failed' ? 'Payment failed due to technical issues' : null,
                'created_at' => $order->created_at,
            ]);
        }
    }
    
}
