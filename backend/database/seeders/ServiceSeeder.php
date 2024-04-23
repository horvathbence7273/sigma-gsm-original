<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('services')->insert([
            ['name' => 'Screen Replacement', 'description' => 'Replacing cracked or unresponsive screens.', 'price' => 149.99, 'estimated_time' => 120],
            ['name' => 'Battery Replacement', 'description' => 'Replacing old or faulty batteries.', 'price' => 79.99, 'estimated_time' => 60],
            ['name' => 'Charging Port Repair', 'description' => 'Fixing issues related to charging the device.', 'price' => 69.99, 'estimated_time' => 90],
            ['name' => 'Water Damage Repair', 'description' => 'Repairing damage caused by liquid exposure.', 'price' => 99.99, 'estimated_time' => 180],
            ['name' => 'Software Update Installation', 'description' => 'Updating to the latest operating system version.', 'price' => 49.99, 'estimated_time' => 30],
            ['name' => 'Data Recovery', 'description' => 'Retrieving lost or inaccessible data.', 'price' => 129.99, 'estimated_time' => 120],
            ['name' => 'Camera Repair', 'description' => 'Fixing the front or back camera issues.', 'price' => 89.99, 'estimated_time' => 90],
            ['name' => 'Speaker/Microphone Repair', 'description' => 'Repairing or replacing audio components.', 'price' => 59.99, 'estimated_time' => 60],
            ['name' => 'Button Replacement', 'description' => 'Replacing non-functional buttons.', 'price' => 49.99, 'estimated_time' => 45],
            ['name' => 'Signal Repair', 'description' => 'Addressing cellular or Wi-Fi connectivity issues.', 'price' => 79.99, 'estimated_time' => 90],
            ['name' => 'Diagnostic Service', 'description' => 'General diagnostic to identify issues.', 'price' => 29.99, 'estimated_time' => 30],
            ['name' => 'Accessory Installation', 'description' => 'Installing screen protectors or cases.', 'price' => 19.99, 'estimated_time' => 15]
        ]);
    }
}
