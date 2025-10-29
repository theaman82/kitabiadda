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
            ['name' => 'Fiction', 'description' => 'Imaginative and narrative stories', 'parent_id' => null],
            ['name' => 'Non-Fiction', 'description' => 'Books based on real facts and information', 'parent_id' => 1],
            ['name' => 'Children', 'description' => 'Books for kids and young readers', 'parent_id' => 2],
            ['name' => 'Science', 'description' => 'Educational and scientific literature', 'parent_id' => 2],
            ['name' => 'Romance', 'description' => 'Love stories and romantic novels', 'parent_id' => 1],
            ['name' => 'Mystery', 'description' => 'Detective and suspense thrillers', 'parent_id' => 1],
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
