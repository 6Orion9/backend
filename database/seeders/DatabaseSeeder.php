<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Categorie;
use App\Models\Scategorie;
use App\Models\Article;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AdminUserSeeder::class);
        // Create test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create sample categories
        $categories = [
            ['category_name' => 'Gaming'],
            ['category_name' => 'Electronics'],
            ['category_name' => 'Accessories'],
        ];

        foreach ($categories as $categoryData) {
            Categorie::create($categoryData);
        }

        // Create sample subcategories
        $subcategories = [
            ['subcategory_name' => 'Gaming Mice', 'categorie_id' => 1],
            ['subcategory_name' => 'Gaming Keyboards', 'categorie_id' => 1],
            ['subcategory_name' => 'Gaming Headsets', 'categorie_id' => 1],
            ['subcategory_name' => 'Gaming Monitors', 'categorie_id' => 1],
            ['subcategory_name' => 'Gaming Chairs', 'categorie_id' => 1],
            ['subcategory_name' => 'Laptops', 'categorie_id' => 2],
            ['subcategory_name' => 'Desktops', 'categorie_id' => 2],
            ['subcategory_name' => 'Cables', 'categorie_id' => 3],
            ['subcategory_name' => 'Adapters', 'categorie_id' => 3],
        ];

        foreach ($subcategories as $subcategoryData) {
            Scategorie::create($subcategoryData);
        }

        // Create sample articles
        $articles = [
            [
                'product_name' => 'Razer DeathAdder V3 Pro',
                'brand' => 'Razer',
                'model_code' => 'RZ-001-001',
                'stock_quantity' => 50,
                'price' => 149.99,
                'main_image' => 'https://images.unsplash.com/photo-1527864550417-7f91c4c4b2c0?w=400',
                'scategorie_id' => 1,
            ],
            [
                'product_name' => 'Corsair K95 RGB Platinum',
                'brand' => 'Corsair',
                'model_code' => 'COR-002-001',
                'stock_quantity' => 30,
                'price' => 199.99,
                'main_image' => 'https://images.unsplash.com/photo-1541140532154-b024d705b90a?w=400',
                'scategorie_id' => 2,
            ],
            [
                'product_name' => 'SteelSeries Arctis 7',
                'brand' => 'SteelSeries',
                'model_code' => 'SS-003-001',
                'stock_quantity' => 25,
                'price' => 149.99,
                'main_image' => 'https://images.unsplash.com/photo-1484704849700-f032a568e944?w=400',
                'scategorie_id' => 3,
            ],
            [
                'product_name' => 'ASUS ROG Swift PG279Q',
                'brand' => 'ASUS',
                'model_code' => 'ASU-004-001',
                'stock_quantity' => 15,
                'price' => 599.99,
                'main_image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=400',
                'scategorie_id' => 4,
            ],
            [
                'product_name' => 'Secretlab Titan Evo 2022',
                'brand' => 'Secretlab',
                'model_code' => 'SL-005-001',
                'stock_quantity' => 20,
                'price' => 449.99,
                'main_image' => 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=400',
                'scategorie_id' => 5,
            ],
            [
                'product_name' => 'Gaming Laptop RTX 4070',
                'brand' => 'MSI',
                'model_code' => 'MSI-006-001',
                'stock_quantity' => 10,
                'price' => 1299.99,
                'main_image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400',
                'scategorie_id' => 6,
            ],
        ];

        foreach ($articles as $articleData) {
            Article::create($articleData);
        }
    }
}
