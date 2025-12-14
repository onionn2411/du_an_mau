<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['iPhone', 'iPad', 'AirPods', 'Phụ kiện'];
        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat,
                'slug' => \Str::slug($cat),
                'image' => 'categories/' . strtolower($cat) . '.jpg'
            ]);
        }
    }
}