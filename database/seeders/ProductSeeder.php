<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
{
    $data = json_decode(file_get_contents(database_path('seeders/data/apple-products.json')), true);

    foreach ($data as $item) {
        $category = Category::where('name', $item['category'])->first();
        
        foreach ($item['products'] as $product) {
            Product::create([
                'name' => $product['name'],
                'slug' => \Str::slug($product['name']),
                'description' => 'Sản phẩm chính hãng Apple Việt Nam, bảo hành 12 tháng.',
                'price' => $product['price'],
                'sale_price' => $product['sale_price'],
                'stock' => $product['stock'],
                'image' => 'products/' . \Str::slug($product['name']) . '.jpg',
                'images' => json_encode([
                    'products/' . \Str::slug($product['name']) . '-1.jpg',
                    'products/' . \Str::slug($product['name']) . '-2.jpg'
                ]),
                'category_id' => $category->id,
                'featured' => rand(0,1),
                'status' => true
            ]);
        }
    }
}}