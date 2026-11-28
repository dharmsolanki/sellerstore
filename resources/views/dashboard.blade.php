<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900">Dashboard</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold">Welcome, {{ auth()->user()->name }}</h3>
                <p class="text-sm text-gray-500">Manage your stores from here.</p>
            </div>
            @if ($stores->isNotEmpty())
                <a href="{{ url('/stores/create') }}"
                    class="px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-medium hover:bg-brand-700">
                    New store
                </a>
            @endif
        </div>

        @if ($stores->isEmpty())
            <div class="mt-8 bg-white rounded-2xl ring-1 ring-gray-200 p-10 text-center">
                <div
                    class="mx-auto h-12 w-12 rounded-xl bg-brand-50 text-brand-600 grid place-items-center text-xl font-bold">
                    +</div>
                <h3 class="mt-4 font-semibold">You don't have a store yet</h3>
                <p class="mt-1 text-sm text-gray-500">Create your first store to start adding products.</p>
                <a href="{{ url('/stores/create') }}"
                    class="inline-block mt-6 px-5 py-2.5 rounded-lg bg-brand-600 text-white text-sm font-medium hover:bg-brand-700">
                    Create your first store
                </a>
            </div>
        @else
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($stores as $store)
                    <div class="bg-white rounded-xl ring-1 ring-gray-200 p-5">
                        <h4 class="font-semibold">{{ $store->name }}</h4>
                        <a href="{{ $store->url }}" target="_blank" rel="noopener"
                            class="mt-1 block text-sm text-brand-700 hover:underline break-all">{{ $store->url }}</a>
                        @if ($store->whatsapp)
                            <p class="mt-3 text-xs text-gray-400">WhatsApp: {{ $store->whatsapp }}</p>
                        @endif

                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('products.index', $store) }}"
                                class="px-3 py-1.5 rounded-lg ring-1 ring-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">Products</a>
                            <a href="{{ route('products.create', $store) }}"
                                class="px-3 py-1.5 rounded-lg bg-brand-600 text-white text-sm font-medium hover:bg-brand-700">Add
                                product</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
