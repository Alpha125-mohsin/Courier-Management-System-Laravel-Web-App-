<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            AdminSeeder::class,
            BranchSeeder::class,
            AgentSeeder::class,
            StatusSeeder::class,
            // Add more seeders if needed
        ]);
    }
}