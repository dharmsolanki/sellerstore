<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StoreController extends Controller
{
    private const RESERVED = [
        'www',
        'app',
        'admin',
        'api',
        'mail',
        'dashboard',
        'login',
        'register',
        'support',
        'help',
        'blog',
        'static',
        'assets',
    ];

    public function create()
    {
        return view('stores.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'whatsapp' => ['required', 'regex:/^[6-9][0-9]{9}$/'],
        ], [
            'whatsapp.regex' => 'Enter a valid 10-digit WhatsApp number (without +91).',
        ]);

        $base = rtrim(Str::limit(Str::slug($data['name']), 50, ''), '-') ?: 'store';

        if (in_array($base, self::RESERVED, true)) {
            throw ValidationException::withMessages([
                'name' => 'This store name is reserved. Please choose another name.',
            ]);
        }

        $slug = $base;
        $i = 2;
        while (Store::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        $request->user()->stores()->create([
            'name'     => $data['name'],
            'slug'     => $slug,
            'whatsapp' => $data['whatsapp'],
        ]);

        return redirect()->route('dashboard');
    }
}
