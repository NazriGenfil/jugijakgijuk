<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('seeding.staff_password');
        if (! $password) {
            $this->command?->warn('Isi STAFF_PASSWORD sebelum membuat akun petugas.');

            return;
        }
        $user = User::firstOrCreate(['email' => config('seeding.staff_email')], [
            'name' => config('seeding.staff_name'), 'password' => $password, 'role' => 'petugas',
        ]);
        if (! $user->isStaff()) {
            throw new \LogicException('Email petugas sudah terdaftar sebagai pemesan.');
        }
    }
}
