@props(['store'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $store->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-white">
    <header class="sticky top-0 z-10 bg-white/90 backdrop-blur border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-4 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2 min-w-0">
                <span class="h-9 w-9 shrink-0 rounded-full bg-brand-600 text-white grid place-items-center font-semibold">{{ strtoupper(mb_substr($store->name, 0, 1)) }}</span>
                <span class="font-semibold truncate">{{ $store->name }}</span>
            </div>
            @if ($store->whatsapp)
                <a href="https://wa.me/91{{ $store->whatsapp }}" target="_blank" rel="noopener"
                   class="shrink-0 px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-medium hover:bg-brand-700">
                    Chat on WhatsApp
                </a>
            @endif
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-8">
        {{ $slot }}
    </main>

    <footer class="border-t border-gray-200 mt-12">
        <div class="max-w-5xl mx-auto px-4 py-6 text-xs text-gray-400">
            Powered by {{ config('app.name') }}
        </div>
    </footer>
</body>
</html>