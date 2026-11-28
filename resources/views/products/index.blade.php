<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-xl font-semibold text-gray-900">Products <span class="text-gray-400 font-normal">· {{ $store->name }}</span></h2>
            <a href="{{ route('products.create', $store) }}" class="shrink-0 px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-medium hover:bg-brand-700">
                Add product
            </a>
        </div>
    </x-slot>

    <div class="max-w-5xl px-4 sm:px-6 lg:px-8 py-8">
        @if (session('status'))
            <div class="mb-4 rounded-lg bg-brand-50 ring-1 ring-brand-200 px-4 py-3 text-sm text-brand-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($products->isEmpty())
            <div class="bg-white rounded-2xl ring-1 ring-gray-200 p-10 text-center">
                <h3 class="font-semibold">No products yet</h3>
                <p class="mt-1 text-sm text-gray-500">Add your first product to show it in your store.</p>
                <a href="{{ route('products.create', $store) }}" class="inline-block mt-6 px-5 py-2.5 rounded-lg bg-brand-600 text-white text-sm font-medium hover:bg-brand-700">
                    Add your first product
                </a>
            </div>
        @else
            <div class="bg-white rounded-2xl ring-1 ring-gray-200 divide-y divide-gray-100">
                @foreach ($products as $product)
                    <div class="flex items-center justify-between gap-4 px-5 py-4">
                        <div class="flex items-center gap-3 min-w-0">
                            @if ($product->image_url)
                                <img src="{{ $product->image_url }}" alt="" class="h-12 w-12 shrink-0 rounded-lg object-cover ring-1 ring-gray-200">
                            @else
                                <div class="h-12 w-12 shrink-0 rounded-lg bg-gray-100"></div>
                            @endif
                            <div class="min-w-0">
                                <p class="font-medium truncate">{{ $product->name }}</p>
                                <p class="text-sm text-gray-500">
                                    ₹{{ number_format($product->price, 2) }}
                                    @unless ($product->in_stock)
                                        <span class="ml-1 text-xs text-gray-400">· Out of stock</span>
                                    @endunless
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 shrink-0">
                            <a href="{{ route('products.edit', [$store, $product]) }}" class="text-sm font-medium text-brand-700 hover:text-brand-900">Edit</a>
                            <form method="POST" action="{{ route('products.destroy', [$store, $product]) }}"
                                  onsubmit="return confirm('Delete this product? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>