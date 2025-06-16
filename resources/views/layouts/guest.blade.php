<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-app-text antialiased bg-app-dark">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <div class="mb-8">
                <a href="/" class="block">
                    <img src="{{ asset('images/InventoryHAKlogo.png') }}" 
                         alt="InventoryHAK Logo" 
                         class="w-24 h-24 sm:w-32 sm:h-32 mx-auto hover:scale-105 transition-transform duration-200"
                         style="image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges;">
                </a>
            </div>

            <div class="w-full sm:max-w-md bg-app-gray shadow-2xl overflow-hidden rounded-2xl border border-app-gray-border backdrop-blur-sm">
                <div class="px-8 py-10">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
