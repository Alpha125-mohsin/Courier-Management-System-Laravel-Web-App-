<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;

class BranchSeeder extends Seeder
{
    public function run()
    {
        $branches = [
            [
                'branch_code' => 'BRN001',
                'name' => 'Karachi Main Branch',
                'address' => 'Main Road, Karachi',
                'city' => 'Karachi',
                'state' => 'Sindh',
                'country' => 'Pakistan',
                'phone' => '021-1234567',
                'email' => 'karachi@courier.com',
                'manager_name' => 'Ali Khan',
                'opening_time' => '09:00:00',
                'closing_time' => '18:00:00',
                'status' => 'active',
            ],
            [
                'branch_code' => 'BRN002',
                'name' => 'Lahore Branch',
                'address' => 'Main Boulevard, Lahore',
                'city' => 'Lahore',
                'state' => 'Punjab',
                'country' => 'Pakistan',
                'phone' => '042-1234567',
                'email' => 'lahore@courier.com',
                'manager_name' => 'Ahmed Raza',
                'opening_time' => '09:00:00',
                'closing_time' => '18:00:00',
                'status' => 'active',
            ],
            [
                'branch_code' => 'BRN003',
                'name' => 'Islamabad Branch',
                'address' => 'Blue Area, Islamabad',
                'city' => 'Islamabad',
                'state' => 'ICT',
                'country' => 'Pakistan',
                'phone' => '051-1234567',
                'email' => 'islamabad@courier.com',
                'manager_name' => 'Sara Khan',
                'opening_time' => '09:00:00',
                'closing_time' => '18:00:00',
                'status' => 'active',
            ],
        ];

        foreach ($branches as $branch) {
            Branch::create($branch);
        }
    }
}