<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
   
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            publisher::class,
            AuthorsTableSeeder::class,
            BookSeeder::class,
            BookVarientSeeder::class,
            AdressSeeder::class,
            CuponSeeder::class,
            OrderSeeder::class,
            OrderItemSeeder::class,
            PaymentSeeder::class,
            PermissionSeeder::class
        ]);
    }


}
