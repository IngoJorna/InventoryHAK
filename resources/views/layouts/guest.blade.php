<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-app-text antialiased bg-app-bg-dark">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <div class="mb-6">
                <a href="/" class="flex items-center justify-center">
                    <x-application-logo class="w-16 h-16 sm:w-20 sm:h-20 fill-current text-app-accent" />
                </a>
            </div>

            <div class="w-full sm:max-w-md bg-app-bg-light shadow-2xl overflow-hidden rounded-xl p-6 sm:p-8">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
