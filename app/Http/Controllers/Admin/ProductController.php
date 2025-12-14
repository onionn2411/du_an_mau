<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $products = Product::with('category')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%")
                      ->orWhere('slug', 'like', "%{$search}%")
                      ->orWhereHas('category', function ($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::pluck('name', 'id');
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'slug'        => 'required|string|unique:products,slug',
            'price'       => 'required|numeric|min:0',
            'sale_price'  => 'nullable|numeric|lte:price',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'images.*'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'nullable|string',
        ]);

        // Tạo SKU tự động
        $lastId = Product::max('id') ?? 0;
        $sku = 'SP' . str_pad($lastId + 1, 6, '0', STR_PAD_LEFT);

        // Upload ảnh chính
        $imagePath = $request->file('image')->store('products', 'public');

        // Upload ảnh phụ (nếu có)
        $gallery = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $gallery[] = $img->store('products', 'public');
            }
        }

        Product::create([
            'name'        => $request->name,
            'slug'        => $request->slug,
            'sku'         => $sku,
            'price'       => $request->price,
            'sale_price'  => $request->sale_price,
            'stock'       => $request->stock,
            'category_id' => $request->category_id,
            'image'       => $imagePath,
            'images'      => !empty($gallery) ? json_encode($gallery) : null,
            'description' => $request->description,
            'featured'    => $request->has('featured') ? 1 : 0,
            'status'      => 1,
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Thêm sản phẩm thành công! SKU: ' . $sku);
    }

    public function edit(Product $product)
    {
        $categories = Category::pluck('name', 'id');
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'slug'        => 'required|string|unique:products,slug,' . $product->id,
            'price'       => 'required|numeric|min:0',
            'sale_price'  => 'nullable|numeric|lte:price',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'images.*'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'nullable|string',
        ]);

        $data = $request->only([
            'name', 'slug', 'price', 'sale_price', 'stock',
            'category_id', 'description'
        ]);
        $data['featured'] = $request->has('featured') ? 1 : 0;

        // Cập nhật ảnh chính
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Cập nhật ảnh phụ
        if ($request->hasFile('images')) {
            if ($product->images) {
                foreach (json_decode($product->images, true) as $oldImg) {
                    Storage::disk('public')->delete($oldImg);
                }
            }
            $gallery = [];
            foreach ($request->file('images') as $img) {
                $gallery[] = $img->store('products', 'public');
            }
            $data['images'] = json_encode($gallery);
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function destroy(Product $product)
    {
        // Xóa ảnh chính
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // Xóa ảnh phụ
        if ($product->images) {
            foreach (json_decode($product->images, true) as $img) {
                Storage::disk('public')->delete($img);
            }
        }

        $product->delete();

        return back()->with('success', 'Xóa sản phẩm thành công!');
    }

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }
}