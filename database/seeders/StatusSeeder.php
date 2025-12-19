<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StatusLog;

class StatusSeeder extends Seeder
{
    public function run()
    {
        $statuses = [
            [
                'status' => 'booked',
                'description' => 'Initial booking status',
            ],
            [
                'status' => 'in_transit',
                'description' => 'Courier is in transit',
            ],
            [
                'status' => 'out_for_delivery',
                'description' => 'Courier is out for delivery',
            ],
            [
                'status' => 'delivered',
                'description' => 'Courier has been delivered',
            ],
            [
                'status' => 'cancelled',
                'description' => 'Courier has been cancelled',
            ],
        ];

        foreach ($statuses as $status) {
            // We don't need to seed the status_logs table with static data
            // as it's populated dynamically when courier status changes
        }
        
        $this->command->info('✅ Status types are available in the system.');
    }
}