<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderItemSeeder extends Seeder
{   public function run(): void
    { $orders = Order::all();
        $books = Book::all();

        foreach ($orders as $order) {
            $numItems = rand(1, 4);
            $booksForOrder = $books->random($numItems);

            foreach ($booksForOrder as $book) {
                $quantity = rand(1, 3);
                $bookPrice = rand(200, 1500);
                $discount = rand(0, 100);
                $subtotal = ($bookPrice - $discount) * $quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $book->id,
                    'quantity' => $quantity,
                    'book_title' => $book->title,
                    'book_price' => $bookPrice,
                    'book_discount' => $discount,
                    'subtotal' => $subtotal,
                ]);
            }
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
