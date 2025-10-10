<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        DB::table('authors')->insert([
            [
                'name' => 'J.K. Rowling',
                'bio' => 'British author, best known for the Harry Potter series.',
                'profile_photo' => 'jk_rowling.jpg',
                'dob' => '1965-07-31',
                'genre' => json_encode(['Fantasy', 'Drama']),
                'education' => 'University of Exeter',
                'language' => 'English',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'George R.R. Martin',
                'bio' => 'American novelist and short story writer, famous for A Song of Ice and Fire.',
                'profile_photo' => 'grr_martin.jpg',
                'dob' => '1948-09-20',
                'genre' => json_encode(['Fantasy', 'Adventure']),
                'education' => 'Northwestern University',
                'language' => 'English',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Agatha Christie',
                'bio' => 'English writer known for her 66 detective novels.',
                'profile_photo' => 'agatha_christie.jpg',
                'dob' => '1890-09-15',
                'genre' => json_encode(['Mystery', 'Crime']),
                'education' => 'Home-schooled',
                'language' => 'English',
                'status' => 'inactive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
    
}
