<x-storefront-layout :store="$store">
    @if ($products->isEmpty())
        <div class="text-center py-16">
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">{{ $store->name }}</h1>
            <p class="mt-2 text-gray-500">Products are coming soon.</p>
        </div>
    @else
        <h1 class="text-xl font-semibold tracking-tight">Products</h1>

        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($products as $product)
                <div>
                    <div class="relative aspect-square overflow-hidden rounded-xl bg-gray-100 ring-1 ring-gray-200">
                        @if ($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy"
                                 class="h-full w-full object-cover {{ $product->in_stock ? '' : 'opacity-50' }}">
                        @else
                            <div class="h-full w-full grid place-items-center text-4xl font-semibold text-gray-300">
                                {{ strtoupper(mb_substr($product->name, 0, 1)) }}
                            </div>
                        @endif

                        @unless ($product->in_stock)
                            <span class="absolute left-2 top-2 rounded-full bg-gray-900/80 px-2.5 py-1 text-xs font-medium text-white">Out of stock</span>
                        @endunless
                    </div>
                    <h3 class="mt-3 text-sm font-medium truncate">{{ $product->name }}</h3>
                    <p class="text-sm text-gray-600">₹{{ number_format($product->price, 2) }}</p>
                </div>
            @endforeach
        </div>
    @endif
</x-storefront-layout>