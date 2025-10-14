<?php

namespace Database\Seeders;

use App\Models\Address;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdressSeeder extends Seeder
{
   
    public function run(): void
    {
        $addresses = [
            [
                'user_id' => 1, // Assuming user with ID 1 exists
                'full_name' => 'John Doe',
                'contact' => '+1234567890',
                'alt_contact' => '+0987654321',
                'pincode' => '100001',
                'landmark' => 'Near Central Park',
                'street' => '123 Main Street',
                'area' => 'Downtown',
                'city' => 'New York',
                'state' => 'New York',
                'address_type' => 'home',
                'status' => true
            ],
            [
                'user_id' => 1,
                'full_name' => 'John Doe',
                'contact' => '+1234567890',
                'alt_contact' => null,
                'pincode' => '100002',
                'landmark' => 'Opposite City Mall',
                'street' => '456 Office Avenue',
                'area' => 'Business District',
                'city' => 'New York',
                'state' => 'New York',
                'address_type' => 'office',
                'status' => false
            ],
            [
                'user_id' => 2, // Assuming user with ID 2 exists
                'full_name' => 'Jane Smith',
                'contact' => '+1122334455',
                'alt_contact' => '+5566778899',
                'pincode' => '900001',
                'landmark' => 'Next to City Library',
                'street' => '789 Oak Road',
                'area' => 'Westside',
                'city' => 'Los Angeles',
                'state' => 'California',
                'address_type' => 'home',
                'status' => true
            ],
            [
                'user_id' => 3, // Assuming user with ID 3 exists
                'full_name' => 'Robert Johnson',
                'contact' => '+9988776655',
                'alt_contact' => null,
                'pincode' => '600001',
                'landmark' => 'Behind Metro Station',
                'street' => '321 Pine Lane',
                'area' => 'North End',
                'city' => 'Chicago',
                'state' => 'Illinois',
                'address_type' => 'home',
                'status' => true
            ],
            [
                'user_id' => 3,
                'full_name' => 'Robert Johnson',
                'contact' => '+9988776655',
                'alt_contact' => '+6677889900',
                'pincode' => '600002',
                'landmark' => 'Near Tech Park',
                'street' => '654 Tech Boulevard',
                'area' => 'IT Corridor',
                'city' => 'Chicago',
                'state' => 'Illinois',
                'address_type' => 'office',
                'status' => false
            ],
            [
                'user_id' => 4, // Assuming user with ID 4 exists
                'full_name' => 'Sarah Wilson',
                'contact' => '+4455667788',
                'alt_contact' => '+8899001122',
                'pincode' => '770001',
                'landmark' => 'Adjacent to City Hospital',
                'street' => '987 Maple Street',
                'area' => 'Eastwood',
                'city' => 'Houston',
                'state' => 'Texas',
                'address_type' => 'home',
                'status' => true
            ],
            [
                'user_id' => 5, // Assuming user with ID 5 exists
                'full_name' => 'Michael Brown',
                'contact' => '+3344556677',
                'alt_contact' => null,
                'pincode' => '850001',
                'landmark' => 'Opposite Supermarket',
                'street' => '147 Cedar Avenue',
                'area' => 'Southside',
                'city' => 'Phoenix',
                'state' => 'Arizona',
                'address_type' => 'home',
                'status' => true
            ]
        ];

        foreach ($addresses as $addressData) {
            Address::create($addressData);
        }
    }
}