<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900">Add product <span class="text-gray-400 font-normal">·
                {{ $store->name }}</span></h2>
    </x-slot>

    <div class="max-w-xl px-4 sm:px-6 lg:px-8 py-8">
        @if (session('status'))
            <div class="mb-4 rounded-lg bg-brand-50 ring-1 ring-brand-200 px-4 py-3 text-sm text-brand-800">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl ring-1 ring-gray-200 p-6">
            <form method="POST" action="{{ route('products.store', $store) }}" enctype="multipart/form-data">
                @csrf

                <div>
                    <x-input-label for="name" value="Product name" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name"
                        :value="old('name')" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="price" value="Price (INR)" />
                    <x-text-input id="price" class="block mt-1 w-full" type="number" name="price" step="0.01"
                        min="0" :value="old('price')" required />
                    <x-input-error :messages="$errors->get('price')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="description" value="Description (optional)" />
                    <textarea id="description" name="description" rows="4"
                        class="block mt-1 w-full border-gray-300 focus:border-brand-500 focus:ring-brand-500 rounded-lg shadow-sm">{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="image" value="Photo (optional)" />
                    <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp"
                        class="block mt-1 w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-brand-700 hover:file:bg-brand-100">
                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    <p class="mt-1 text-xs text-gray-500">JPG, PNG or WebP, up to 2 MB.</p>
                </div>

                <label class="mt-4 flex items-center gap-2 text-sm text-gray-700">
                    <input type="hidden" name="in_stock" value="0">
                    <input type="checkbox" name="in_stock" value="1" @checked(old('in_stock', '1') == '1')
                        class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                    In stock
                </label>

                <div class="mt-6">
                    <x-primary-button>Add product</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
