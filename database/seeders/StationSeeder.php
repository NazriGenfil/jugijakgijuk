<?php

namespace Database\Seeders;

use App\Models\Station;
use Illuminate\Database\Seeder;

class StationSeeder extends Seeder
{
    public function run(): void
    {
        Station::upsert([
            ['code' => 'ST001', 'name' => 'Pasar Senen'],
            ['code' => 'ST002', 'name' => 'Jakarta Timur'],
            ['code' => 'ST003', 'name' => 'Cikarang'],
            ['code' => 'ST004', 'name' => 'Jatibarang'],
            ['code' => 'ST005', 'name' => 'Cirebon'],
            ['code' => 'ST006', 'name' => 'Babakan'],
            ['code' => 'ST007', 'name' => 'Brebes'],
            ['code' => 'ST008', 'name' => 'Gambir'],
            ['code' => 'ST009', 'name' => 'Yogyakarta'],
            ['code' => 'ST010', 'name' => 'Solo Balapan'],
            ['code' => 'ST011', 'name' => 'Surabaya Gubeng'],
            ['code' => 'ST012', 'name' => 'Bandung'],
            ['code' => 'ST013', 'name' => 'Semarang Tawang'],
            ['code' => 'ST014', 'name' => 'Purwokerto'],
            ['code' => 'ST015', 'name' => 'Madiun'],
            ['code' => 'ST016', 'name' => 'Tes'],
        ], ['code'], ['code']);
    }
}
