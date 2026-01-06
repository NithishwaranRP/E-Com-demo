<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Get or create categories
        $vegetables = Category::firstOrCreate(
            ['name' => 'Vegetables'],
            ['slug' => Str::slug('Vegetables'), 'is_active' => true, 'icon' => '🥬']
        );

        $fruits = Category::firstOrCreate(
            ['name' => 'Fruits'],
            ['slug' => Str::slug('Fruits'), 'is_active' => true, 'icon' => '🍎']
        );

        $dairy = Category::firstOrCreate(
            ['name' => 'Dairy'],
            ['slug' => Str::slug('Dairy'), 'is_active' => true, 'icon' => '🥛']
        );

        $grains = Category::firstOrCreate(
            ['name' => 'Grains'],
            ['slug' => Str::slug('Grains'), 'is_active' => true, 'icon' => '🌾']
        );

        // Create sample products
        $products = [
            [
                'category_id' => $vegetables->id,
                'name' => 'Fresh Organic Tomatoes',
                'price' => 4.99,
                'sale_price' => 3.99,
                'weight' => '500g Pack',
                'description' => 'Fresh organic tomatoes, perfect for salads and cooking.',
                'stock_quantity' => 100,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $vegetables->id,
                'name' => 'Fresh Spinach',
                'price' => 3.49,
                'sale_price' => null,
                'weight' => '250g Pack',
                'description' => 'Fresh green spinach, rich in iron and vitamins.',
                'stock_quantity' => 80,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $fruits->id,
                'name' => 'Fresh Red Apples',
                'price' => 5.99,
                'sale_price' => 4.99,
                'weight' => '1kg Pack',
                'description' => 'Crisp and sweet red apples, perfect for snacking.',
                'stock_quantity' => 150,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $fruits->id,
                'name' => 'Fresh Bananas',
                'price' => 2.99,
                'sale_price' => null,
                'weight' => '1kg Bunch',
                'description' => 'Sweet and ripe bananas, great for breakfast.',
                'stock_quantity' => 120,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $dairy->id,
                'name' => 'Fresh Whole Milk',
                'price' => 3.99,
                'sale_price' => 3.49,
                'weight' => '1 Liter',
                'description' => 'Fresh whole milk, rich and creamy.',
                'stock_quantity' => 200,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $dairy->id,
                'name' => 'Organic Eggs',
                'price' => 6.99,
                'sale_price' => null,
                'weight' => '12 Pieces',
                'description' => 'Farm-fresh organic eggs.',
                'stock_quantity' => 90,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $grains->id,
                'name' => 'Premium Basmati Rice',
                'price' => 12.99,
                'sale_price' => 10.99,
                'weight' => '1kg Pack',
                'description' => 'Premium quality basmati rice, long grain and aromatic.',
                'stock_quantity' => 75,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $grains->id,
                'name' => 'Whole Wheat Bread',
                'price' => 2.99,
                'sale_price' => null,
                'weight' => '400g Loaf',
                'description' => 'Fresh whole wheat bread, baked daily.',
                'stock_quantity' => 60,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $vegetables->id,
                'name' => 'Fresh Carrots',
                'price' => 2.49,
                'sale_price' => 1.99,
                'weight' => '500g Pack',
                'description' => 'Fresh crunchy carrots, perfect for salads.',
                'stock_quantity' => 110,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $fruits->id,
                'name' => 'Fresh Oranges',
                'price' => 4.99,
                'sale_price' => null,
                'weight' => '1kg Pack',
                'description' => 'Juicy and sweet oranges, rich in vitamin C.',
                'stock_quantity' => 95,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $dairy->id,
                'name' => 'Greek Yogurt',
                'price' => 5.99,
                'sale_price' => 4.99,
                'weight' => '500g Container',
                'description' => 'Creamy Greek yogurt, high in protein.',
                'stock_quantity' => 70,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $grains->id,
                'name' => 'Organic Quinoa',
                'price' => 8.99,
                'sale_price' => 7.49,
                'weight' => '500g Pack',
                'description' => 'Organic quinoa, a superfood grain.',
                'stock_quantity' => 50,
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($products as $productData) {
            $productData['slug'] = Str::slug($productData['name']);
            $productData['sku'] = 'SKU-' . strtoupper(Str::random(8));
            Product::firstOrCreate(
                ['slug' => $productData['slug']],
                $productData
            );
        }
    }
}

