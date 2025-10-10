<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category; // ✅ Import your Category model

class CategorySeeder extends Seeder  // ✅ Rename seeder to CategorySeeder (best practice)
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiction', 'description' => 'Imaginative and narrative stories'],
            ['name' => 'Non-Fiction', 'description' => 'Books based on real facts and information'],
            ['name' => 'Children', 'description' => 'Books for kids and young readers'],
            ['name' => 'Science', 'description' => 'Educational and scientific literature'],
            ['name' => 'Romance', 'description' => 'Love stories and romantic novels'],
            ['name' => 'Mystery', 'description' => 'Detective and suspense thrillers'],
        ];

        foreach ($categories as $data) {
            Category::create([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'description' => $data['description'],
                'status' => true,
            ]);
        }
    }
}
