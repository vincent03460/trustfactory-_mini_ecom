<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::insert([
            [
                'name' => 'Apple iPhone 15',
                'price' => 999.99,
                'stock_quantity' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Samsung Galaxy S23',
                'price' => 899.99,
                'stock_quantity' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sony WH-1000XM5 Headphones',
                'price' => 349.99,
                'stock_quantity' => 40,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Apple MacBook Pro 14"',
                'price' => 1999.99,
                'stock_quantity' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dell XPS 13',
                'price' => 1299.99,
                'stock_quantity' => 15,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Nintendo Switch OLED',
                'price' => 349.99,
                'stock_quantity' => 35,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Google Pixel 8',
                'price' => 799.99,
                'stock_quantity' => 18,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bose QuietComfort Earbuds II',
                'price' => 299.99,
                'stock_quantity' => 22,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sony PlayStation 5',
                'price' => 499.99,
                'stock_quantity' => 12,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Apple iPad Air',
                'price' => 599.99,
                'stock_quantity' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
