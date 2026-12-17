<?php

namespace Database\Seeders;

use App\Models\Locomotive;
use Illuminate\Database\Seeder;

class LocomotiveSeeder extends Seeder
{
    public function run(): void
    {
        Locomotive::upsert([
            ['code' => 'CC001', 'name' => 'Argo Bromo Anggrek', 'type' => 'KAJJ'],
            ['code' => 'CC002', 'name' => 'Argo Lawu', 'type' => 'KAJJ'],
            ['code' => 'CC003', 'name' => 'Argo Dwipangga', 'type' => 'KAJJ'],
            ['code' => 'CC004', 'name' => 'Gajayana', 'type' => 'KAJJ'],
            ['code' => 'CC005', 'name' => 'Taksaka', 'type' => 'KAJJ'],
            ['code' => 'CC006', 'name' => 'Lodaya', 'type' => 'KAJJ'],
            ['code' => 'CC007', 'name' => 'Sancaka', 'type' => 'KAJJ'],
            ['code' => 'CC008', 'name' => 'Fajar Utama', 'type' => 'KAJJ'],
            ['code' => 'CC009', 'name' => 'Commuter Line Bogor', 'type' => 'KRL'],
            ['code' => 'CC010', 'name' => 'Commuter Line Bekasi', 'type' => 'KRL'],
            ['code' => 'CC011', 'name' => 'MRT Jakarta Selatan', 'type' => 'MRT'],
            ['code' => 'CC012', 'name' => 'LRT Jabodebek', 'type' => 'LRT'],
            ['code' => 'CC013', 'name' => 'Railink Soetta', 'type' => 'RAILINK'],
            ['code' => 'CC014', 'name' => 'Kahuripan', 'type' => 'KAJJ'],
            ['code' => 'CC015', 'name' => 'Sri Tanjung', 'type' => 'KAJJ'],
        ], ['code'], ['code']);
    }
}
