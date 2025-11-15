<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookVariant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookVarientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
     $books = Book::all();

        foreach ($books as $book) {
            // Create new condition variant
            BookVariant::create([
                'book_id' => $book->id,
                'condition' => 'new',
                'price' => rand(300, 1500),
                'quantity' => rand(5, 50),
                'sold_by' => 1,
                'sku' => 'BK-' . $book->id . '-NEW-' . uniqid(),
                'mrp' => rand(400, 1800),
                'status' => 'active', // This is enum, so string is correct
            ]);

            // Create old condition variant for some books
            if (rand(0, 1)) {
                BookVariant::create([
                    'book_id' => $book->id,
                    'condition' => 'old',
                    'price' => rand(150, 800),
                    'quantity' => rand(1, 20),
                    'sold_by' => 1,
                    'sku' => 'BK-' . $book->id . '-OLD-' . uniqid(),
                    'mrp' => rand(200, 1000),
                    'status' => 'active',
                ]);
            }
        }
    }
}
