<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        return view('cart.index');
    }

    public function add($id)
    {
        $product = Product::findOrFail($id);

        $cart = session('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'name'     => $product->name,
                'price'    => $product->sale_price ?? $product->price,
                'image'    => $product->image,
                'quantity' => 1,
                'stock'    => $product->stock,
            ];
        }

        session(['cart' => $cart]);

        return back()->with('success', 'Đã thêm vào giỏ hàng!');
    }

    public function update(Request $request, $id)
    {
        $cart = session('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = (int) $request->quantity;

            if ($cart[$id]['quantity'] <= 0 || $cart[$id]['quantity'] > $cart[$id]['stock']) {
                unset($cart[$id]);
            }
        }

        session(['cart' => $cart]);

        return response()->json(['success' => true]);
    }

    public function remove($id)
    {
        $cart = session('cart');
        unset($cart[$id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Đã xóa khỏi giỏ hàng!');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Đã làm trống giỏ hàng!');
    }
}
