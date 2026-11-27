<?php

namespace App\Http\Controllers;

use App\Models\Store;

class StorefrontController extends Controller
{
    public function show(string $subdomain)
    {
        $store = Store::where('slug', $subdomain)->firstOrFail();

        return view('storefront.show', compact('store'));
    }
}