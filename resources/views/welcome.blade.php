<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-900 antialiased">

    <header class="sticky top-0 z-10 bg-white/80 backdrop-blur border-b border-gray-200/70">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2">
                <span class="h-8 w-8 rounded-lg bg-brand-600 text-white grid place-items-center font-bold">{{ strtoupper(substr(config('app.name'), 0, 1)) }}</span>
                <span class="font-semibold tracking-tight">{{ config('app.name') }}</span>
            </a>
            <nav class="flex items-center gap-2 text-sm">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-4 py-2 rounded-lg bg-brand-600 text-white font-medium hover:bg-brand-700">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 font-medium text-gray-600 hover:text-gray-900">Log in</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-brand-600 text-white font-medium hover:bg-brand-700">Get started</a>
                @endauth
            </nav>
        </div>
    </header>

    <section class="bg-gradient-to-b from-brand-50 via-white to-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-16 pb-20 text-center">
            <span class="inline-block px-3 py-1 rounded-full bg-brand-100 text-brand-800 text-xs font-medium">Built for small sellers</span>
            <h1 class="mt-6 text-4xl sm:text-6xl font-bold tracking-tight text-gray-900">
                Launch your online store<br class="hidden sm:block"> <span class="text-brand-600">in minutes</span>
            </h1>
            <p class="mt-6 text-lg text-gray-600 max-w-2xl mx-auto">
                Create your store, add products and share one link with your customers. No technical skills needed.
            </p>
            @guest
                <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('register') }}" class="px-6 py-3 rounded-lg bg-brand-600 text-white font-medium shadow-sm hover:bg-brand-700">Create your store</a>
                    <a href="{{ route('login') }}" class="px-6 py-3 rounded-lg bg-white text-gray-700 font-medium ring-1 ring-gray-300 hover:bg-gray-50">Log in</a>
                </div>
            @endguest

            <div class="mt-14 max-w-3xl mx-auto rounded-2xl bg-white shadow-xl ring-1 ring-gray-200 overflow-hidden text-left">
                <div class="flex items-center gap-2 px-4 py-3 bg-gray-50 border-b border-gray-200">
                    <span class="h-3 w-3 rounded-full bg-gray-300"></span>
                    <span class="h-3 w-3 rounded-full bg-gray-300"></span>
                    <span class="h-3 w-3 rounded-full bg-gray-300"></span>
                    <span class="ml-3 flex-1 max-w-xs px-3 py-1 rounded-md bg-white ring-1 ring-gray-200 text-xs text-gray-500 truncate">/s/your-store</span>
                </div>
                <div class="p-6">
                    <div class="h-4 w-40 rounded bg-gray-200"></div>
                    <div class="mt-2 h-3 w-64 rounded bg-gray-100"></div>
                    <div class="mt-6 grid grid-cols-3 gap-4">
                        @foreach (range(1, 3) as $i)
                            <div>
                                <div class="aspect-square rounded-lg bg-brand-50 ring-1 ring-brand-100"></div>
                                <div class="mt-3 h-3 w-20 rounded bg-gray-200"></div>
                                <div class="mt-2 h-3 w-12 rounded bg-brand-200"></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-20">
        <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-center">How it works</h2>
        <div class="mt-12 grid gap-8 sm:grid-cols-3">
            @foreach ([
                ['Create your account', 'Sign up with your email and mobile number.'],
                ['Set up your store', 'Add your store name and list your products with prices.'],
                ['Share your link', 'Send your store link to customers and start selling.'],
            ] as $index => $step)
                <div class="rounded-xl border border-gray-200 p-6">
                    <span class="h-9 w-9 rounded-full bg-brand-600 text-white grid place-items-center text-sm font-semibold">{{ $index + 1 }}</span>
                    <h3 class="mt-4 font-semibold">{{ $step[0] }}</h3>
                    <p class="mt-2 text-sm text-gray-600">{{ $step[1] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <footer class="border-t border-gray-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 text-sm text-gray-500">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </div>
    </footer>

</body>
</html>