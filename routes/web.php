<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\ProductController;

Route::domain('{subdomain}.' . config('app.domain'))->group(function () {
    Route::get('/', [StorefrontController::class, 'show'])->name('storefront.show');
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $stores = auth()->user()->stores()->latest()->get();

    return view('dashboard', compact('stores'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/stores/create', [StoreController::class, 'create'])->name('stores.create');
    Route::post('/stores', [StoreController::class, 'store'])->name('stores.store');

    Route::get('/stores/{store}/products', [ProductController::class, 'index'])->name('products.index')->whereNumber('store');

    Route::get('/stores/{store}/products/create', [ProductController::class, 'create'])->name('products.create')->whereNumber('store');
    Route::post('/stores/{store}/products', [ProductController::class, 'store'])->name('products.store')->whereNumber('store');

    Route::get('/stores/{store}/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit')->whereNumber(['store', 'product']);
    Route::put('/stores/{store}/products/{product}', [ProductController::class, 'update'])->name('products.update')->whereNumber(['store', 'product']);
    Route::delete('/stores/{store}/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy')->whereNumber(['store', 'product']);
});

require __DIR__ . '/auth.php';
