<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Tukang.in') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('front_end/images/tukangicon.png') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800|outfit:500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="market-surface font-sans text-slate-950 antialiased">
        <div class="min-h-screen">
            <header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-stone-200/80 bg-stone-50/80 backdrop-blur-xl">
                <div class="shell-container py-4">
                    <div class="flex items-center justify-between gap-4">
                        <a href="{{ route('index') }}" class="inline-flex items-center gap-3">
                            <span class="flex h-12 w-12 items-center justify-center rounded-[1.4rem] bg-slate-950 font-['Outfit'] text-lg font-black text-white">T</span>
                            <div>
                                <p class="font-['Outfit'] text-lg font-bold tracking-tight text-slate-950">Tukang.in</p>
                                <p class="text-xs uppercase tracking-[0.28em] text-slate-500">Service marketplace</p>
                            </div>
                        </a>

                        <nav class="hidden items-center gap-2 lg:flex">
                            <a href="{{ route('workers.index') }}" class="app-nav-link {{ request()->routeIs('workers.*') ? 'app-nav-link-active' : '' }}">Cari Tukang</a>
                            <a href="{{ route('categories.index') }}" class="app-nav-link {{ request()->routeIs('categories.*') ? 'app-nav-link-active' : '' }}">Kategori</a>
                            <a href="{{ route('index') }}#cara-kerja" class="app-nav-link">Cara Kerja</a>
                        </nav>

                        <div class="hidden items-center gap-3 lg:flex">
                            @auth
                                <a href="{{ route('dashboard') }}" class="button-secondary">Dashboard</a>
                                @if (auth()->user()->isCustomer())
                                    <a href="{{ route('service-requests.create') }}" class="button-primary">Buat Request</a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="button-ghost">Login</a>
                                <a href="{{ route('register') }}" class="button-primary">Buat Request</a>
                            @endauth
                        </div>

                        <button @click="open = !open" class="inline-flex items-center justify-center rounded-2xl border border-stone-300 bg-white p-3 text-slate-700 lg:hidden">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                            </svg>
                        </button>
                    </div>

                    <div x-show="open" x-transition class="mt-4 space-y-2 rounded-[1.75rem] border border-stone-200 bg-white p-4 lg:hidden">
                        <a href="{{ route('workers.index') }}" class="sidebar-link {{ request()->routeIs('workers.*') ? 'sidebar-link-active' : '' }}">Cari Tukang</a>
                        <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'sidebar-link-active' : '' }}">Kategori</a>
                        <a href="{{ route('index') }}#cara-kerja" class="sidebar-link">Cara Kerja</a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="sidebar-link">Dashboard</a>
                            @if (auth()->user()->isCustomer())
                                <a href="{{ route('service-requests.create') }}" class="button-primary w-full">Buat Request</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="sidebar-link">Login</a>
                            <a href="{{ route('register') }}" class="button-primary w-full">Buat Request</a>
                        @endauth
                    </div>
                </div>
            </header>

            <main>
                {{ $slot }}
            </main>

            <footer class="border-t border-stone-200 bg-white/80">
                <div class="shell-container grid gap-8 py-10 lg:grid-cols-[1.1fr_0.9fr_0.8fr]">
                    <div>
                        <p class="font-['Outfit'] text-2xl font-black text-slate-950">Tukang.in</p>
                        <p class="mt-3 max-w-md text-sm leading-7 text-slate-600">
                            Platform jasa rumah yang membantu pelanggan menemukan tukang terpercaya dengan pencarian cepat, booking jelas, dan reputasi dua arah.
                        </p>
                    </div>
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.26em] text-slate-500">Marketplace</p>
                        <div class="mt-4 space-y-3 text-sm text-slate-700">
                            <a href="{{ route('workers.index') }}" class="block hover:text-slate-950">Cari Tukang</a>
                            <a href="{{ route('categories.index') }}" class="block hover:text-slate-950">Kategori Layanan</a>
                            <a href="{{ route('register') }}" class="block hover:text-slate-950">Gabung Sebagai Tukang</a>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.26em] text-slate-500">Kepercayaan</p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <span class="badge-soft">Verifikasi profil</span>
                            <span class="badge-soft">Rating dua arah</span>
                            <span class="badge-soft">Pembayaran fleksibel</span>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
