<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Agent;
use Illuminate\Support\Facades\Hash;

class AgentSeeder extends Seeder
{
    public function run()
    {
        $agentUsers = [
            [
                'name' => 'Agent Karachi',
                'email' => 'agent1@courier.com',
                'password' => Hash::make('password123'),
                'role' => 'agent',
                'phone' => '03001234569',
                'address' => 'Karachi Address',
                'city' => 'Karachi',
                'branch_id' => 1,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Agent Lahore',
                'email' => 'agent2@courier.com',
                'password' => Hash::make('password123'),
                'role' => 'agent',
                'phone' => '03001234570',
                'address' => 'Lahore Address',
                'city' => 'Lahore',
                'branch_id' => 2,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($agentUsers as $userData) {
            $user = User::create($userData);
            
            Agent::create([
                'user_id' => $user->id,
                'agent_code' => 'AGT' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                'branch_id' => $user->branch_id,
                'designation' => 'Courier Agent',
                'salary' => 35000,
                'joining_date' => now()->subMonths(6),
                'status' => 'active',
            ]);
        }
    }
}