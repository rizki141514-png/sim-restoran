<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Food
            ['name' => 'Makanan Utama', 'type' => 'food', 'description' => 'Menu hidangan utama (nasi, mie, lauk)'],
            ['name' => 'Snack', 'type' => 'food', 'description' => 'Cemilan dan makanan ringan'],
            ['name' => 'Dessert', 'type' => 'food', 'description' => 'Hidangan penutup manis'],
            ['name' => 'Paket Hemat', 'type' => 'food', 'description' => 'Paket combo makanan + minuman'],
            // Drink
            ['name' => 'Minuman Dingin', 'type' => 'drink', 'description' => 'Es teh, es jeruk, dan minuman dingin lainnya'],
            ['name' => 'Minuman Panas', 'type' => 'drink', 'description' => 'Kopi, teh panas, cokelat panas'],
            ['name' => 'Jus & Smoothie', 'type' => 'drink', 'description' => 'Jus buah segar dan smoothies'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['name' => $cat['name']], [
                'type'        => $cat['type'],
                'description' => $cat['description'],
                'is_active'   => true,
            ]);
        }
    }
}
