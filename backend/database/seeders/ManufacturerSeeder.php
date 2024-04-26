<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManufacturerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("manufacturers")->insert([
            ['id' => 1, 'name' => 'Apple'],
            ['id' => 2, 'name' => 'Samsung'],
            ['id' => 3, 'name' => 'Xiaomi'],
            ['id' => 4, 'name' => 'Huawei'],
            ['id' => 5, 'name' => 'LG'],
            ['id' => 6, 'name' => 'Redmi'],
        ]);
    }
}