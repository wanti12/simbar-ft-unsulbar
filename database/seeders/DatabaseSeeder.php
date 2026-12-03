<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Cukup panggil AdminSeeder saja di sini secara bersih
        $this->call([
            AdminSeeder::class,
        ]);
    }
}