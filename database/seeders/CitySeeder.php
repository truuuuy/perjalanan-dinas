<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\City;
class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    City::insert([
        ['name' => 'Kota Bandung', 'latitude' => -6.9175, 'longitude' => 107.6191, 'province' => 'Jawa Barat', 'island' => 'Jawa', 'is_foreign' => false],
        ['name' => 'Jakarta Pusat', 'latitude' => -6.2088, 'longitude' => 106.8456, 'province' => 'DKI Jakarta', 'island' => 'Jawa', 'is_foreign' => false],
        ['name' => 'Surabaya', 'latitude' => -7.2575, 'longitude' => 112.7521, 'province' => 'Jawa Timur', 'island' => 'Jawa', 'is_foreign' => false],
        ['name' => 'Medan', 'latitude' => 3.5952, 'longitude' => 98.6722, 'province' => 'Sumatera Utara', 'island' => 'Sumatera', 'is_foreign' => false],
        ['name' => 'Denpasar', 'latitude' => -8.6705, 'longitude' => 115.2126, 'province' => 'Bali', 'island' => 'Bali', 'is_foreign' => false],
        ['name' => 'Singapore', 'latitude' => 1.3521, 'longitude' => 103.8198, 'province' => '-', 'island' => '-', 'is_foreign' => true],
    ]);
}
}
