<?php

namespace App\Http\Controllers;

use App\Models\Store;

class StorefrontController extends Controller
{
    public function show(string $subdomain)
    {
        $store = Store::where('slug', $subdomain)->firstOrFail();
        $products = $store->products()->latest()->get();

        return view('storefront.show', compact('store', 'products'));
    }
}