<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $cat1 = Category::create(['name' => 'Одежда', 'slug' => 'clothes']);
        $cat2 = Category::create(['name' => 'Брелоки', 'slug' => 'keychains']);
        $cat3 = Category::create(['name' => 'Обувь', 'slug' => 'shoes']);
        $cat4 = Category::create(['name' => 'Украшения', 'slug' => 'accessories']);

        Product::create(['category_id' => $cat2->id, 'name' => 'Брелок "Маска"', 'description' => 'Какая-то заглушка мужне набранное лишне тексто на пробу', 'price' => 300, 'stock' => 10, 'image_url' => 'keychain1.jpg', 'is_active' => true]);
        Product::create(['category_id' => $cat3->id, 'name' => 'Кеды "Звёзды"', 'description' => 'Какая-то заглушка мужне набранное лишне тексто на пробу', 'price' => 12000, 'stock' => 5, 'image_url' => 'shoes1.jpg', 'is_active' => true]);
        Product::create(['category_id' => $cat1->id, 'name' => 'Кеды "2000 касссет"', 'description' => 'Какая-то заглушка мужне набранное лишне тексто на пробу', 'price' => 11000, 'stock' => 20, 'image_url' => 'socks1.jpg', 'is_active' => true]);
        Product::create(['category_id' => $cat1->id, 'name' => 'Майка "Сова"', 'description' => 'Какая-то заглушка мужне набранное лишне тексто на пробу', 'price' => 4000, 'stock' => 8, 'image_url' => 'top1.jpg', 'is_active' => true]);
        Product::create(['category_id' => $cat1->id, 'name' => 'Топ "Медуза"', 'description' => 'Какая-то заглушка мужне набранное лишне тексто на пробу', 'price' => 7500, 'stock' => 12, 'image_url' => 'top2.jpg', 'is_active' => true]);
        Product::create(['category_id' => $cat1->id, 'name' => 'Худи "Крылья"', 'description' => 'Какая-то заглушка мужне набранное лишне тексто на пробу', 'price' => 1100, 'stock' => 6, 'image_url' => 'hoodie1.jpg', 'is_active' => true]);
    }
}

