<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil ProductSeeder yang sudah kita buat tadi
        $this->call([
            ProductSeeder::class,
        ]);
    }
}