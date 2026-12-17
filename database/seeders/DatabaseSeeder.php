<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([StationSeeder::class, LocomotiveSeeder::class, UserSeeder::class]);
        if (app()->isLocal() && config('seeding.demo_password')) {
            $this->call(DemoSeeder::class);
        }
    }
}
