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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
         $this->call(AuthorsTableSeeder::class);
        $this->call([
            CategorySeeder::class,
        ]);
        $this->call(UserSeeder::class);
        $this->call(sellerSeeder::class);
        $this->call(publisher::class);
        $this->call(BookSeeder::class);
        $this->call(CuponSeeder::class);
        $this->call(AdressSeeder::class);
        $this->call(OrderSeeder::class);
        $this->call(OrderItemSeeder::class);
        $this->call(PaymentSeeder::class);
         $this->call([
        Publisher::class,
    ]);
    }


}
