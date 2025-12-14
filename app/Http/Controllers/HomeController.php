<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all(); // danh mục
        $featured = Product::where('is_featured', true)->take(8)->get(); // sản phẩm nổi bật
        $newProducts = Product::latest()->take(8)->get(); // sản phẩm mới

        return view('home', [
            'categories' => $categories,
            'featured' => $featured,
            'newProducts' => $newProducts,
        ]);
    }
}