<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;
use App\Models\Author;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {   $books = [
            [
                'title' => 'Harry Potter and the Philosopher\'s Stone',
                'slug' => 'harry-potter-philosophers-stone',
                'category_id' => 1, // Fiction
                'edition' => 'First Edition',
                'publisher_id' => 1, // Penguin
                'language' => 'English',
                'total_pages' => '320',
                'isbn' => '9780747532743',
                'description' => 'The first novel in the Harry Potter series and Rowling\'s debut novel.',
                'height' => '20.3',
                'width' => '12.7',
                'weight' => '0.3',
            ],
            [
                'title' => 'The Shining',
                'slug' => 'the-shining',
                'category_id' => 4, // Mystery
                'edition' => 'Paperback',
                'publisher_id' => 2, // HarperCollins
                'language' => 'English',
                'total_pages' => '447',
                'isbn' => '9780385121675',
                'description' => 'A horror novel by Stephen King.',
                'height' => '17.8',
                'width' => '10.8',
                'weight' => '0.4',
            ],
            [
                'title' => 'A Game of Thrones',
                'slug' => 'game-of-thrones',
                'category_id' => 3, // Science Fiction
                'edition' => 'Illustrated Edition',
                'publisher_id' => 3, // Simon & Schuster
                'language' => 'English',
                'total_pages' => '694',
                'isbn' => '9780553103540',
                'description' => 'The first novel in A Song of Ice and Fire series.',
                'height' => '23.4',
                'width' => '15.6',
                'weight' => '1.1',
            ],
            [
                'title' => 'Murder on the Orient Express',
                'slug' => 'murder-orient-express',
                'category_id' => 4, // Mystery
                'edition' => 'Classic Edition',
                'publisher_id' => 4, // Macmillan
                'language' => 'English',
                'total_pages' => '256',
                'isbn' => '9780062693662',
                'description' => 'A detective novel by Agatha Christie.',
                'height' => '19.8',
                'width' => '12.9',
                'weight' => '0.3',
            ],
            [
                'title' => 'Sapiens: A Brief History of Humankind',
                'slug' => 'sapiens-brief-history',
                'category_id' => 2, // Non-Fiction
                'edition' => 'Updated Edition',
                'publisher_id' => 5, // Hachette
                'language' => 'English',
                'total_pages' => '512',
                'isbn' => '9780062316097',
                'description' => 'A book by Yuval Noah Harari.',
                'height' => '20.3',
                'width' => '13.5',
                'weight' => '0.6',
            ],
        ];

        foreach ($books as $bookData) {
            $book = Book::create($bookData);
            
            // Attach random authors
            $authors = Author::inRandomOrder()->limit(rand(1, 2))->get();
            $book->authors()->attach($authors);
        }
    }
}