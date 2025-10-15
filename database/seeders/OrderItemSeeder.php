<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderItemSeeder extends Seeder
{   public function run(): void
    {
        $orders = Order::all();
        $books = Book::all();

        if ($orders->isEmpty() || $books->isEmpty()) {
            $this->command->info('No orders or books found. Please run OrderSeeder and BookSeeder first.');
            return;
        }

        $orderItems = [];

        foreach ($orders as $order) {
            $numberOfItems = rand(1, 4);
            
            for ($i = 0; $i < $numberOfItems; $i++) {
                $book = $books->random();
                $quantity = rand(1, 3);
                $bookPrice = $book->price;
                $bookDiscount = $this->calculateRandomDiscount($bookPrice);
                $subtotal = ($bookPrice - $bookDiscount) * $quantity;

                $orderItems[] = [
                    'order_id' => $order->id,
                    'book_id' => $book->id,
                    'quantity' => $quantity,
                    'book_title' => $book->title,
                    'book_price' => $bookPrice,
                    'book_discount' => $bookDiscount,
                    'subtotal' => $subtotal,
                    'created_at' => $order->created_at,
                    'updated_at' => $order->updated_at,
                ];
            }
        }

        // Insert all order items
        foreach ($orderItems as $orderItemData) {
            OrderItem::create($orderItemData);
        }
    }

    /**
     * Calculate random discount for a book
     */
    private function calculateRandomDiscount($bookPrice): float
    {
        $discountTypes = [
            0, // No discount
            $bookPrice * 0.05, // 5% discount
            $bookPrice * 0.10, // 10% discount
            $bookPrice * 0.15, // 15% discount
            rand(10, 50), // Fixed amount discount
        ];
        
        return $discountTypes[array_rand($discountTypes)];
    }
    
}
