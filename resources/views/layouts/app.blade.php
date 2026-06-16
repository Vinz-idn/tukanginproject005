<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('front_end/images/tukangicon.png') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800|outfit:500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="app-surface font-sans antialiased">
        @php
            $isAdminArea = auth()->check() && auth()->user()->isAdmin() && (request()->routeIs('admin.*') || request()->routeIs('dashboard.admin'));
        @endphp

        <div class="min-h-screen">
            @include('layouts.navigation')

            @isset($header)
                <header class="border-b border-stone-200/80 bg-stone-50/90 backdrop-blur-xl">
                    <div class="shell-container py-6 sm:py-7">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="pb-12 pt-8 sm:pt-10">
                @if ($isAdminArea)
                    <div class="shell-container grid gap-6 xl:grid-cols-[280px_minmax(0,1fr)]">
                        @include('admin.partials.sidebar')
                        <div class="min-w-0">
                            {{ $slot }}
                        </div>
                    </div>
                @else
                    {{ $slot }}
                @endif
            </main>
        </div>

        @stack('scripts')
    </body>
</html>
