<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class AppleProductsSeeder extends Seeder
{
    public function run()
    {
        $mac = Category::where('slug', 'mac')->first();
        $watch = Category::where('slug', 'watch')->first();

        // Mac
        Product::create([
            'name' => 'MacBook Pro 14 inch M4 Pro',
            'slug' => 'macbook-pro-14-m4-pro',
            'price' => 52990000,
            'sale_price' => 49990000,
            'short_description' => 'Chip M4 Pro cực mạnh',
            'description' => '...',
            'image' => 'products/macbook-pro-14.jpg',
            'category_id' => $mac->id,
            'featured' => true,
            'status' => 1
        ]);

        // Watch
        Product::create([
            'name' => 'Apple Watch Series 10 46mm',
            'slug' => 'apple-watch-series-10',
            'price' => 12990000,
            'image' => 'products/watch-s10.jpg',
            'category_id' => $watch->id,
            'featured' => true,
            'status' => 1
        ]);

    }
}