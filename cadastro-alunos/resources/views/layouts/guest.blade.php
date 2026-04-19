<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-white antialiased bg-slate-900 flex flex-col sm:justify-center items-center min-h-screen pt-6 sm:pt-0">
        
        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-slate-800 shadow-2xl overflow-hidden sm:rounded-lg border border-white/30 backdrop-blur-sm">
            <div class="flex justify-center mb-6">
                <h1 class="text-3xl font-extrabold text-white tracking-widest uppercase border-b border-white pb-2">
                    Tech<span class="font-light">Academy</span>
                </h1>
            </div>

            {{ $slot }}
        </div>
    </body>
</html>