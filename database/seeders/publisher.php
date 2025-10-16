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
            'Lucent’s Publications',
            'Kiran Publication',
            'Arihant Publications',
            'S. Chand Publishing',
            'McGraw Hill Education',
            'Pearson Education',
            'Oxford University Press',
            'Ramesh Publishing House',
            'Tata McGraw Hill',
            'Upkar Prakashan',
        ];

        foreach ($publishers as $name) {
            Publisher::firstOrCreate([
                'name' => $name,
            ]);
        }

        $this->command->info('✅ Publishers table seeded successfully!');
    }
}
