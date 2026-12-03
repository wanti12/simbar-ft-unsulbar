<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Super Admin
        User::updateOrCreate(
            ['email' => 'superadmin@simbar.com'], // Cek berdasarkan email supaya tidak duplikat
            [
                'name' => 'Super Admin SIMBAR',
                'nim' => null,
                'role' => 'super_admin',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Buat Akun Admin Fakultas
        User::updateOrCreate(
            ['email' => 'admin@simbar.com'], // Cek berdasarkan email supaya tidak duplikat
            [
                'name' => 'Staf Fakultas Teknik',
                'nim' => null,
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );
    }
}