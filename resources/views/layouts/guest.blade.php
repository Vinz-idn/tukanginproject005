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
    <body class="market-surface font-sans text-slate-950 antialiased">
        <div class="min-h-screen px-4 py-8 sm:px-6 lg:px-8">
            <div class="mx-auto grid max-w-6xl gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:items-center">
                <div class="hero-glow">
                    <div class="relative">
                        <div class="glass-bar inline-flex items-center gap-3 px-4 py-2 text-xs font-semibold uppercase tracking-[0.26em] text-teal-700">
                            <span class="h-2 w-2 rounded-full bg-teal-500"></span>
                            Marketplace jasa rumah modern
                        </div>
                        <a href="{{ route('index') }}" class="mt-8 inline-flex items-center gap-3 font-['Outfit'] text-lg font-bold text-slate-950">
                            <span class="flex h-12 w-12 items-center justify-center rounded-[1.4rem] bg-slate-950 text-lg font-black text-white">T</span>
                            Tukang.in
                        </a>
                        <h1 class="mt-8 max-w-xl font-['Outfit'] text-4xl font-black tracking-tight text-slate-950 sm:text-5xl lg:text-6xl">
                            Pesan tukang terpercaya dengan alur yang terasa seperti platform premium.
                        </h1>
                        <p class="mt-5 max-w-xl text-base leading-8 text-slate-600 sm:text-lg">
                            Dari pencarian mitra jasa sampai pembayaran dan rating dua arah, semua tetap utuh dengan pengalaman UI yang jauh lebih rapi.
                        </p>
                    </div>
                </div>

                <div class="panel max-w-xl p-6 sm:p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
