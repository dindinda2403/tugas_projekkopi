<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data menu kopi untuk jualan
        $products = [
            [
                'name' => 'Espresso Bold',
                'slug' => Str::slug('Espresso Bold'),
                'description' => 'Kopi hitam pekat dengan ekstraksi terbaik.',
                'price' => 22000,
                'image' => 'products/espresso.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'The Loft Latte',
                'slug' => Str::slug('The Loft Latte'),
                'description' => 'Kopi susu lembut khas racikan The Loft Cafe.',
                'price' => 28000,
                'image' => 'products/latte.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Creamy Cappuccino',
                'slug' => Str::slug('Creamy Cappuccino'),
                'description' => 'Paduan espresso, susu, dan foam tebal yang creamy.',
                'price' => 30000,
                'image' => 'products/cappuccino.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Memasukkan data ke tabel products
        DB::table('products')->insert($products);
    }
}