<?php

namespace Database\Seeders;

use App\Models\Seller;
use Illuminate\Database\Seeder;

class sellerSeeder extends Seeder
{
    public function run(): void
    {
        $sellers = [
            [
                'user_id' => 1,
                'contact' => '+1234567890',
                'status' => true,
            ],
            [
                'user_id' => 2,
                'contact' => '+1122334455',
                'status' => true,
            ],
            [
                'user_id' => 3,
                'contact' => '+9988776655',
                'status' => false,
            ],
            [
                'user_id' => 4,
                'contact' => '+4455667788',
                'status' => true,
            ],
            [
                'user_id' => 5,
                'contact' => '+3344556677',
                'status' => true,
            ],
            [
                'user_id' => 6,
                'contact' => '+6677889900',
                'status' => false,
            ],
            [
                'user_id' => 7,
                'contact' => '+7788990011',
                'status' => true,
            ],
            [
                'user_id' => 8,
                'contact' => '+8899001122',
                'status' => false,
            ],
            [
                'user_id' => 9,
                'contact' => '+9900112233',
                'status' => true,
            ],
            [
                'user_id' => 10,
                'contact' => '+1011121314',
                'status' => true,
            ],
        ];

        foreach ($sellers as $sellerData) {
            Seller::create($sellerData);
        }
    }
}
