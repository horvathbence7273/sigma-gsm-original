<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("phones")->insert([
            ['id' => 1, 'name' => 'iPhone 14 Pro Max', 'manufacturer' => 'Apple', 'operatingSystem' => 'iOS', 'batteryCapacity' => '4323 mAh', 'RAM' => '6 GB', 'colorOptions' => 'Deep Purple, Silver, Gold, Space Black', 'price' => '$1099'],
            ['id' => 2, 'name' => 'Samsung Galaxy S22', 'manufacturer' => 'Samsung', 'operatingSystem' => 'Android', 'batteryCapacity' => '3700 mAh', 'RAM' => '8 GB', 'colorOptions' => 'Phantom Black, White, Pink Gold, Green', 'price' => '$799'],
            ['id' => 3, 'name' => 'Xiaomi Mi 11', 'manufacturer' => 'Xiaomi', 'operatingSystem' => 'Android', 'batteryCapacity' => '4600 mAh', 'RAM' => '8 GB', 'colorOptions' => 'Horizon Blue, Cloud White, Midnight Gray', 'price' => '$749'],
            ['id' => 4, 'name' => 'iPhone 13', 'manufacturer' => 'Apple', 'operatingSystem' => 'iOS', 'batteryCapacity' => '3240 mAh', 'RAM' => '4 GB', 'colorOptions' => 'Pink, Blue, Midnight, Starlight, Red', 'price' => '$699'],
            ['id' => 5, 'name' => 'Samsung Galaxy Note 20', 'manufacturer' => 'Samsung', 'operatingSystem' => 'Android', 'batteryCapacity' => '4300 mAh', 'RAM' => '8 GB', 'colorOptions' => 'Mystic Bronze, Mystic Green, Mystic Gray', 'price' => '$949'],
            ['id' => 6, 'name' => 'Xiaomi Redmi Note 11', 'manufacturer' => 'Xiaomi', 'operatingSystem' => 'Android', 'batteryCapacity' => '5000 mAh', 'RAM' => '4 GB', 'colorOptions' => 'Graphite Gray, Pearl White, Star Blue', 'price' => '$189'],
            ['id' => 7, 'name' => 'iPhone SE (2022)', 'manufacturer' => 'Apple', 'operatingSystem' => 'iOS', 'batteryCapacity' => '2018 mAh', 'RAM' => '4 GB', 'colorOptions' => 'Midnight, Starlight, (PRODUCT)RED', 'price' => '$429'],
            ['id' => 8, 'name' => 'Samsung Galaxy Z Flip3', 'manufacturer' => 'Samsung', 'operatingSystem' => 'Android', 'batteryCapacity' => '3300 mAh', 'RAM' => '8 GB', 'colorOptions' => 'Cream, Green, Lavender, Phantom Black', 'price' => '$999'],
            ['id' => 9, 'name' => 'Xiaomi Mi 10', 'manufacturer' => 'Xiaomi', 'operatingSystem' => 'Android', 'batteryCapacity' => '4780 mAh', 'RAM' => '8 GB', 'colorOptions' => 'Twilight Grey, Coral Green', 'price' => '$699'],
            ['id' => 10, 'name' => 'iPhone 12', 'manufacturer' => 'Apple', 'operatingSystem' => 'iOS', 'batteryCapacity' => '2815 mAh', 'RAM' => '4 GB', 'colorOptions' => 'Black, White, Red, Green, Blue, Purple', 'price' => '$799'],
            ['id' => 11, 'name' => 'Samsung Galaxy S21', 'manufacturer' => 'Samsung', 'operatingSystem' => 'Android', 'batteryCapacity' => '4000 mAh', 'RAM' => '8 GB', 'colorOptions' => 'Phantom Gray, Phantom White, Phantom Violet, Phantom Pink', 'price' => '$799'],
            ['id' => 12, 'name' => 'Xiaomi Redmi Note 10', 'manufacturer' => 'Xiaomi', 'operatingSystem' => 'Android', 'batteryCapacity' => '5000 mAh', 'RAM' => '4 GB', 'colorOptions' => 'Onyx Gray, Pebble White, Lake Green', 'price' => '$199'],
            ['id' => 13, 'name' => 'iPhone 11', 'manufacturer' => 'Apple', 'operatingSystem' => 'iOS', 'batteryCapacity' => '3110 mAh', 'RAM' => '4 GB', 'colorOptions' => 'Purple, Yellow, Green, Black, White, Red', 'price' => '$499'],
            ['id' => 14, 'name' => 'Samsung Galaxy A52', 'manufacturer' => 'Samsung', 'operatingSystem' => 'Android', 'batteryCapacity' => '4500 mAh', 'RAM' => '6 GB', 'colorOptions' => 'Awesome Black, Awesome White, Awesome Violet, Awesome Blue', 'price' => '$349'],
            ['id' => 15, 'name' => 'Xiaomi Poco X3 NFC', 'manufacturer' => 'Xiaomi', 'operatingSystem' => 'Android', 'batteryCapacity' => '5160 mAh', 'RAM' => '6 GB', 'colorOptions' => 'Cobalt Blue, Shadow Gray', 'price' => '$229']
        ]);
    }
}
