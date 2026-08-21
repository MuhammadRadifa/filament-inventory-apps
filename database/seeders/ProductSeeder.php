<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::query()->pluck('id')->all();

        $products = [
            ['code' => 'PRD-0001', 'name' => 'Wireless Mouse', 'price' => 150000, 'stock' => 40, 'is_active' => true],
            ['code' => 'PRD-0002', 'name' => 'Mechanical Keyboard', 'price' => 750000, 'stock' => 15, 'is_active' => true],
            ['code' => 'PRD-0003', 'name' => 'USB-C Cable', 'price' => 45000, 'stock' => 200, 'is_active' => true],
            ['code' => 'PRD-0004', 'name' => 'Instant Coffee 200g', 'price' => 68000, 'stock' => 0, 'is_active' => true],
            ['code' => 'PRD-0005', 'name' => 'Green Tea Box', 'price' => 32000, 'stock' => 120, 'is_active' => true],
            ['code' => 'PRD-0006', 'name' => 'Ballpoint Pen (12pcs)', 'price' => 25000, 'stock' => 300, 'is_active' => true],
            ['code' => 'PRD-0007', 'name' => 'A4 Notebook', 'price' => 18000, 'stock' => 0, 'is_active' => false],
            ['code' => 'PRD-0008', 'name' => 'Desk Lamp', 'price' => 210000, 'stock' => 8, 'is_active' => true],
            ['code' => 'PRD-0009', 'name' => 'Ceramic Mug', 'price' => 55000, 'stock' => 60, 'is_active' => true],
            ['code' => 'PRD-0010', 'name' => 'Power Bank 10000mAh', 'price' => 320000, 'stock' => 0, 'is_active' => true],
            ['code' => 'PRD-0011', 'name' => 'Bluetooth Speaker', 'price' => 480000, 'stock' => 22, 'is_active' => true],
            ['code' => 'PRD-0012', 'name' => 'Laptop Stand', 'price' => 175000, 'stock' => 33, 'is_active' => true],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['code' => $product['code']],
                [...$product, 'category_id' => $categories[array_rand($categories)] ?? null],
            );
        }
    }
}
