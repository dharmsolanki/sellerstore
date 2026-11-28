<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request, int $store)
    {
        $store = $this->ownedStore($request, $store);
        $products = $store->products()->latest()->get();

        return view('products.index', compact('store', 'products'));
    }

    public function create(Request $request, int $store)
    {
        $store = $this->ownedStore($request, $store);

        return view('products.create', compact('store'));
    }

    public function store(Request $request, int $store)
    {
        $store = $this->ownedStore($request, $store);
        $data = $request->validate($this->rules());

        $path = $request->hasFile('image')
            ? $request->file('image')->store('products', 'public')
            : null;

        $store->products()->create([
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'price'       => $data['price'],
            'image_path'  => $path,
            'in_stock'    => $request->boolean('in_stock'),
        ]);

        return redirect()->route('products.create', $store)->with('status', 'Product added.');
    }

    public function edit(Request $request, int $store, int $product)
    {
        $store = $this->ownedStore($request, $store);
        $product = $store->products()->findOrFail($product);

        return view('products.edit', compact('store', 'product'));
    }

    public function update(Request $request, int $store, int $product)
    {
        $store = $this->ownedStore($request, $store);
        $product = $store->products()->findOrFail($product);
        $data = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            $this->deleteImage($product);
            $product->image_path = $request->file('image')->store('products', 'public');
        }

        $product->name = $data['name'];
        $product->description = $data['description'] ?? null;
        $product->price = $data['price'];
        $product->in_stock = $request->boolean('in_stock');
        $product->save();

        return redirect()->route('products.index', $store)->with('status', 'Product updated.');
    }

    public function destroy(Request $request, int $store, int $product)
    {
        $store = $this->ownedStore($request, $store);
        $product = $store->products()->findOrFail($product);

        $this->deleteImage($product);
        $product->delete();

        return redirect()->route('products.index', $store)->with('status', 'Product deleted.');
    }

    private function ownedStore(Request $request, int $store): Store
    {
        return $request->user()->stores()->findOrFail($store);
    }

    private function deleteImage(Product $product): void
    {
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
    }

    private function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price'       => ['required', 'numeric', 'min:0', 'max:9999999.99', 'decimal:0,2'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}