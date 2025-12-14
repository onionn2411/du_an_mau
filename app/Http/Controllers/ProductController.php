<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->where('status', true);

        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->firstOrFail();
            $query->where('category_id', $category->id);
            $title = $category->name;
        } else {
            $title = 'Tất cả sản phẩm';
        }

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
            $title = 'Tìm kiếm: ' . $request->q;
        }

        $products = $query->paginate(12);

        return view('products.index', compact('products', 'title'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $related = Product::where('category_id', $product->category_id)
                         ->where('id', '!=', $product->id)
                         ->take(4)->get();

        return view('products.show', compact('product', 'related'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        $products = Product::where('name', 'like', "%{$query}%")->paginate(12);

        return view('products.index', [
            'products' => $products,
            'title' => "Kết quả tìm kiếm: '{$query}'", // truyền $title
        ]);
    }

    public function edit(Product $product)
    {
    }

    public function update(Request $request, Product $product)
    {
 
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = $category->products()->paginate(12);

        return view('products.index', [
            'products' => $products,
            'title' => $category->name, // truyền biến $title
        ]);
    }

    
}