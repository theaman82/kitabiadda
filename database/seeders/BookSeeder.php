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
    {
        $books = [
            [
                'sold_by' => '1',
                'title' => 'Advanced Chemistry',
                'slug' => 'advanced-chemistry',
                'category_id' => 1, // Assuming Science category
                'author_id' => 1,
                'edition' => '5th Edition',
                'publisher' => 'Science Publishers',
                'language' => 'English',
                'total_pages' => '450',
                'isbn' => '978-1234567890',
                'description' => 'Comprehensive guide to advanced chemistry concepts',
                'mrp' => '1200',
                'price' => '899',
                'condition' => 'new',
                'sku' => 'CHEM-001',
                'quantity' => '50',
                'height' => '9.5',
                'width' => '7.5',
                'weight' => '1.2'
            ],
            [
                'sold_by' => '1',

                'title' => 'Mathematics for Engineers',
                'slug' => 'mathematics-for-engineers',
                'category_id' => 2, // Assuming Mathematics category
                'author_id' => 2,
                'edition' => '3rd Edition',
                'publisher' => 'Engineering Press',
                'language' => 'English',
                'total_pages' => '600',
                'isbn' => '978-1234567891',
                'description' => 'Essential mathematics concepts for engineering students',
                'mrp' => '1500',
                'price' => '1100',
                'condition' => 'new',
                'sku' => 'MATH-001',
                'quantity' => '35',
                'height' => '10.0',
                'width' => '8.0',
                'weight' => '1.5'
            ],
            [
                'sold_by' => '2',

                'title' => 'English Grammar Mastery',
                'slug' => 'english-grammar-mastery',
                'category_id' => 2, // Assuming Language category
                'author_id' => 3,
                'edition' => '2nd Edition',
                'publisher' => 'Language House',
                'language' => 'English',
                'total_pages' => '300',
                'isbn' => '978-1234567892',
                'description' => 'Complete guide to English grammar and composition',
                'mrp' => '800',
                'price' => '650',
                'condition' => 'old',
                'sku' => 'ENG-001',
                'quantity' => '20',
                'height' => '9.0',
                'width' => '7.0',
                'weight' => '0.8'
            ],
            [
                'sold_by' => '3',

                'title' => 'Physics Fundamentals',
                'slug' => 'physics-fundamentals',
                'category_id' => 1, // Science category
                'author_id' => 2,
                'edition' => '4th Edition',
                'publisher' => 'Physics World',
                'language' => 'English',
                'total_pages' => '550',
                'isbn' => '978-1234567893',
                'description' => 'Fundamental concepts of physics with practical examples',
                'mrp' => '1300',
                'price' => '950',
                'condition' => 'new',
                'sku' => 'PHY-001',
                'quantity' => '40',
                'height' => '9.8',
                'width' => '7.8',
                'weight' => '1.3'
            ],
         
        ];

        foreach ($books as $bookData) {
            Book::create($bookData);
        }
    }
}