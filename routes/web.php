<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\ProductController as FrontProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\CheckoutController;


// =========================
// FRONTEND HOME
// =========================
Route::get('/', function () {
    $categories   = \App\Models\Category::with('products')->get();
    $featured     = \App\Models\Product::where('featured', true)->latest()->take(8)->get();
    $newProducts  = \App\Models\Product::latest()->take(8)->get();

    return view('home', compact('categories', 'featured', 'newProducts'));
})->name('home');


// =========================
// SẢN PHẨM
// =========================
Route::get('/products', [FrontProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [FrontProductController::class, 'show'])->name('products.show');
Route::get('/search', [FrontProductController::class, 'search'])->name('search');
Route::get('/category/{slug}', [FrontProductController::class, 'category'])->name('products.category');


// =========================
// GIỎ HÀNG
// =========================
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');


// =========================
// ADMIN
// =========================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class)->names('categories');
    Route::resource('products', AdminProductController::class)->names('products');
    Route::resource('orders', OrderController::class)->names('orders');
    Route::resource('users', AdminUserController::class)->names('users');

    Route::post('users/{user}/toggle', [AdminUserController::class, 'toggleStatus'])->name('users.toggle');
    Route::post('users/{user}/reset-password', [AdminUserController::class, 'resetPassword'])->name('users.reset-password');
});


// =========================
// AUTH + PROFILE + CHECKOUT
// =========================
Route::middleware('auth')->group(function () {

    // profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/orders', [ProfileController::class, 'orders'])->name('profile.orders');
    Route::get('/profile/orders/{order}', [ProfileController::class, 'orderShow'])->name('profile.order.show');
    Route::put('/profile/password', [ProfileController::class, 'changePassword'])->name('profile.password.update');

    // checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // 🔥 Route bị thiếu — đã thêm
    Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
});

require __DIR__.'/auth.php';
