<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    { 
        $this->call(UserSeeder::class);

        \App\Models\User::factory(10)->create();

        $this->call(ManufacturerSeeder::class);
        $this->call(PhoneSeeder::class);
        $this->call(ServiceSeeder::class);
        $this->call(RoleSeeder::class);

        $admin = User::find(1);
        $admin->roles()->attach(1);
    }
}