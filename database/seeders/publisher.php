<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class publisher extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $publishers = [
            ['name' => 'rakhesh prakashan'],
            ['name' => 'penguin random house'],
            ['name' => 'harpercollins'],
            ['name' => 'children'],
            ['name' => 'science'],
            ['name' => 'romance'],
            ['name' => 'mystery'],
        ];

        foreach ($publishers as $data) {
            \App\Models\publisher::create([
                'name' => $data['name'],
            ]);
        }
    }
}
