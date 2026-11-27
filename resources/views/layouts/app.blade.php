<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-50">
<div x-data="{ open: false }" class="min-h-screen">

    <!-- Mobile top bar -->
    <div class="lg:hidden sticky top-0 z-30 flex items-center justify-between h-14 px-4 bg-white border-b border-gray-200">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
            <span class="h-8 w-8 rounded-lg bg-brand-600 text-white grid place-items-center font-bold">{{ strtoupper(substr(config('app.name'), 0, 1)) }}</span>
            <span class="font-semibold tracking-tight">{{ config('app.name') }}</span>
        </a>
        <button @click="open = true" class="p-2 -mr-2 text-gray-600" aria-label="Open menu">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    <!-- Mobile overlay -->
    <div x-show="open" style="display: none;" class="fixed inset-0 z-40 bg-gray-900/40 lg:hidden" @click="open = false"></div>

    <!-- Sidebar -->
    <aside :class="open ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 flex flex-col transition-transform duration-200 lg:translate-x-0">
        <div class="h-16 flex items-center gap-2 px-5 border-b border-gray-100">
            <span class="h-8 w-8 rounded-lg bg-brand-600 text-white grid place-items-center font-bold">{{ strtoupper(substr(config('app.name'), 0, 1)) }}</span>
            <span class="font-semibold tracking-tight">{{ config('app.name') }}</span>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10"/></svg>
                Dashboard
            </a>
            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('profile.*') ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a3 3 0 11-6 0 3 3 0 016 0zM5 20a7 7 0 0114 0"/></svg>
                Profile
            </a>
        </nav>

        <div class="p-4 border-t border-gray-100">
            <div class="text-sm font-medium truncate">{{ auth()->user()->name }}</div>
            <div class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="text-sm font-medium text-gray-600 hover:text-gray-900">Log out</button>
            </form>
        </div>
    </aside>

    <!-- Content -->
    <div class="lg:pl-64">
        @isset($header)
            <header class="bg-white border-b border-gray-200">
                <div class="px-4 sm:px-6 lg:px-8 py-5">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main>
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>