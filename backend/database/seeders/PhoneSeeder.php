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
            ['name' => 'uPhone 14 Pro Max', 'manufacturer_id' => '1', 'operatingSystem' => 'iOS', 'batteryCapacity' => 4323, 'RAM' => 6, 'colorOptions' => 'Deep Purple, Silver, Gold, Space Black', 'price' => 1099],
            ['name' => 'Singsung Universe S22', 'manufacturer_id' => '2', 'operatingSystem' => 'Android', 'batteryCapacity' => 3700, 'RAM' => 8, 'colorOptions' => 'Phantom Black, White, Pink Gold, Green', 'price' => 799],
            ['name' => 'Xayomi Mi 11', 'manufacturer_id' => '3', 'operatingSystem' => 'Android', 'batteryCapacity' => 4600, 'RAM' => 8, 'colorOptions' => 'Horizon Blue, Cloud White, Midnight Gray', 'price' => 749],
            ['name' => 'uPhone 13', 'manufacturer_id' => '1', 'operatingSystem' => 'iOS', 'batteryCapacity' => 3240, 'RAM' => 4, 'colorOptions' => 'Pink, Blue, Midnight, Starlight, Red', 'price' => 699],
            ['name' => 'Singsung Universe Book 20', 'manufacturer_id' => '2', 'operatingSystem' => 'Android', 'batteryCapacity' => 4300, 'RAM' => 8, 'colorOptions' => 'Mystic Bronze, Mystic Green, Mystic Gray', 'price' => 949],
            ['name' => 'Xayomi Blueyu Book 11', 'manufacturer_id' => '3', 'operatingSystem' => 'Android', 'batteryCapacity' => 5000, 'RAM' => 4, 'colorOptions' => 'Graphite Gray, Pearl White, Star Blue', 'price' => 189],
            ['name' => 'uPhone SE (2022)', 'manufacturer_id' => '1', 'operatingSystem' => 'iOS', 'batteryCapacity' => 2018, 'RAM' => 4, 'colorOptions' => 'Midnight, Starlight, (PRODUCT)RED', 'price' => 429],
            ['name' => 'Singsung Universe Z Flip3', 'manufacturer_id' => '2', 'operatingSystem' => 'Android', 'batteryCapacity' => 3300, 'RAM' => 8, 'colorOptions' => 'Cream, Green, Lavender, Phantom Black', 'price' => 999],
            ['name' => 'Xayomi Yu 10', 'manufacturer_id' => '3', 'operatingSystem' => 'Android', 'batteryCapacity' => 4780, 'RAM' => 8, 'colorOptions' => 'Twilight Grey, Coral Green', 'price' => 699],
            ['name' => 'uPhone 12', 'manufacturer_id' => '1', 'operatingSystem' => 'iOS', 'batteryCapacity' => 2815, 'RAM' => 4, 'colorOptions' => 'Black, White, Red, Green, Blue, Purple', 'price' => 799],
            ['name' => 'Singsung Universe S21', 'manufacturer_id' => '2', 'operatingSystem' => 'Android', 'batteryCapacity' => 4000, 'RAM' => 8, 'colorOptions' => 'Phantom Gray, Phantom White, Phantom Violet, Phantom Pink', 'price' => 799],
            ['name' => 'Xayomi Blueyu Book 10', 'manufacturer_id' => '3', 'operatingSystem' => 'Android', 'batteryCapacity' => 5000, 'RAM' => 4, 'colorOptions' => 'Onyx Gray, Pebble White, Lake Green', 'price' => 199],
            ['name' => 'uPhone 11', 'manufacturer_id' => '1', 'operatingSystem' => 'iOS', 'batteryCapacity' => 3110, 'RAM' => 4, 'colorOptions' => 'Purple, Yellow, Green, Black, White, Red', 'price' => 499],
            ['name' => 'Singsung Universe A52', 'manufacturer_id' => '2', 'operatingSystem' => 'Android', 'batteryCapacity' => 4500, 'RAM' => 6, 'colorOptions' => 'Awesome Black, Awesome White, Awesome Violet, Awesome Blue', 'price' => 349],
            ['name' => 'Xayomi Loco X3 NFC', 'manufacturer_id' => '3', 'operatingSystem' => 'Android', 'batteryCapacity' => 5160, 'RAM' => 6, 'colorOptions' => 'Cobalt Blue, Shadow Gray', 'price' => 229]
        ]);
    }
}
