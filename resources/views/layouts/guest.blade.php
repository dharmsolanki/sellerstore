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
    <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10">
        <a href="/" class="flex items-center gap-2">
            <span class="h-10 w-10 rounded-xl bg-brand-600 text-white grid place-items-center text-lg font-bold">{{ strtoupper(substr(config('app.name'), 0, 1)) }}</span>
            <span class="text-xl font-semibold tracking-tight">{{ config('app.name') }}</span>
        </a>

        <div class="w-full sm:max-w-md mt-8 px-6 py-8 bg-white rounded-2xl shadow-sm ring-1 ring-gray-200">
            {{ $slot }}
        </div>
    </div>
</body>
</html>