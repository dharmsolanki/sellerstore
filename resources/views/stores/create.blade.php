<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900">Create a store</h2>
    </x-slot>

    <div class="max-w-xl px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-2xl ring-1 ring-gray-200 p-6">
            <form method="POST" action="{{ route('stores.store') }}">
                @csrf

                <div>
                    <x-input-label for="name" value="Store name" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="whatsapp" value="WhatsApp number" />
                    <x-text-input id="whatsapp" class="block mt-1 w-full" type="tel" name="whatsapp" :value="old('whatsapp', auth()->user()->mobile)" required inputmode="numeric" maxlength="10" />
                    <x-input-error :messages="$errors->get('whatsapp')" class="mt-2" />
                    <p class="mt-1 text-xs text-gray-500">Customers will contact you on this number.</p>
                </div>

                <div class="mt-6 flex items-center gap-3">
                    <x-primary-button>Create store</x-primary-button>
                    <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>