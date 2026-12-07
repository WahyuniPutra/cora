<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('faviconbaru.png') }}" />
        <link rel="apple-touch-icon" href="{{ asset('faviconbaru.png') }}" />

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <div class="w-full max-w-7xl px-4 flex justify-end">
                <div class="inline-flex items-center gap-3 text-sm text-gray-600">
                    <a href="{{ route('locale.switch', 'id') }}" class="inline-flex items-center gap-1.5 {{ app()->getLocale() === 'id' ? 'font-semibold text-gray-900' : '' }}">
                        <svg class="w-4 h-3 rounded-[2px] border border-gray-200 shrink-0" viewBox="0 0 640 480"><g fill-rule="evenodd"><path fill="#e70011" d="M0 0h640v240H0z"/><path fill="#ffffff" d="M0 240h640v240H0z"/></g></svg>
                        <span>ID</span>
                    </a>
                    <span class="text-gray-300">|</span>
                    <a href="{{ route('locale.switch', 'en') }}" class="inline-flex items-center gap-1.5 {{ app()->getLocale() === 'en' ? 'font-semibold text-gray-900' : '' }}">
                        <svg class="w-4 h-3 rounded-[2px] border border-gray-200 shrink-0" viewBox="0 0 640 480"><path fill="#012169" d="M0 0h640v480H0z"/><path fill="#FFF" d="m75 0 245 184v112L75 480H0V330l197-150L0 30V0h75zm490 0L320 184v112l245 184h75V330L443 180 640 30V0h-75z"/><path stroke="#FFF" stroke-width="80" d="M320 0v480M0 240h640"/><path stroke="#C8102E" stroke-width="48" d="M320 0v480M0 240h640"/><path fill="#C8102E" d="m0 0 240 180h-46L0 35V0zm640 0L400 180h46l194-145V0zm0 480L400 300h46l194 145v35zM0 480l240-180h-46L0 445v35z"/></svg>
                        <span>EN</span>
                    </a>
                </div>
            </div>
            <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
