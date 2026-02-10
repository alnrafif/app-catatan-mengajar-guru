<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {

        if (!User::where('email', 'admin@sekolah.dev')->exists()) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@sekolah.dev',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => true
            ]);
        }

        $this->call([
            GuruSeeder::class,
            MataPelajaranSeeder::class,
            KelasSeeder::class,
            SiswaSeeder::class,
            JadwalSeeder::class,
            AbsensiSiswaSeeder::class,
        ]);
    }
}