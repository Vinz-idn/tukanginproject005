<nav x-data="{ open: false }" class="sticky top-0 z-50 border-b border-stone-200/80 bg-stone-50/82 backdrop-blur-xl">
    <div class="shell-container py-4">
        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-4 lg:gap-8">
                <a href="{{ route('index') }}" class="inline-flex items-center gap-3" aria-label="Kembali ke home">
                    <span class="flex h-12 w-12 items-center justify-center rounded-[1.4rem] bg-slate-950 font-['Outfit'] text-lg font-black text-white">T</span>
                    <div class="hidden sm:block">
                        <p class="font-['Outfit'] text-lg font-bold tracking-tight text-slate-950">Tukang.in</p>
                        <p class="text-xs uppercase tracking-[0.26em] text-slate-500">Workspace</p>
                    </div>
                </a>

                <div class="hidden items-center gap-2 lg:flex">
                    <a href="{{ route('dashboard') }}" class="app-nav-link {{ request()->routeIs('dashboard') || request()->routeIs('dashboard.*') ? 'app-nav-link-active' : '' }}">Dashboard</a>
                    <a href="{{ route('workers.index') }}" class="app-nav-link {{ request()->routeIs('workers.*') ? 'app-nav-link-active' : '' }}">Cari Tukang</a>
                    <a href="{{ route('categories.index') }}" class="app-nav-link {{ request()->routeIs('categories.*') ? 'app-nav-link-active' : '' }}">Kategori</a>
                    @if (Auth::user()->isCustomer())
                        <a href="{{ route('service-requests.create') }}" class="app-nav-link {{ request()->routeIs('service-requests.create') ? 'app-nav-link-active' : '' }}">Buat Request</a>
                    @endif
                    @if (Auth::user()->isWorker())
                        <a href="{{ route('dashboard.worker.open-requests') }}" class="app-nav-link {{ request()->routeIs('dashboard.worker.open-requests') ? 'app-nav-link-active' : '' }}">Request Terbuka</a>
                        <a href="{{ route('worker-profile.edit') }}" class="app-nav-link {{ request()->routeIs('worker-profile.*') ? 'app-nav-link-active' : '' }}">Profil Jasa</a>
                    @endif
                </div>
            </div>

            <div class="hidden items-center gap-3 lg:flex">
                @php
                    $profilePhotoPath = Auth::user()->photo_path ?? Auth::user()->workerProfile?->photo_path;
                    $photoExists = $profilePhotoPath && \Storage::disk('public')->exists($profilePhotoPath);
                @endphp

                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-3 rounded-full border border-stone-300 bg-white px-3 py-2 shadow-sm transition hover:border-slate-400">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-full bg-teal-100 text-sm font-bold text-teal-800">
                                @if ($photoExists)
                                    <img src="{{ asset('storage/'.$profilePhotoPath) }}" alt="{{ Auth::user()->name }}" class="h-full w-full object-cover">
                                @else
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                @endif
                            </span>
                            <span class="text-left">
                                <span class="block text-sm font-semibold text-slate-900">{{ Auth::user()->name }}</span>
                                <span class="block text-xs uppercase tracking-[0.24em] text-slate-500">{{ Auth::user()->readable_type }}</span>
                            </span>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Akun Saya
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Logout
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <button @click="open = !open" class="inline-flex items-center justify-center rounded-2xl border border-stone-300 bg-white p-3 text-slate-700 lg:hidden">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>

        <div x-show="open" x-transition class="mt-4 space-y-2 rounded-[1.75rem] border border-stone-200 bg-white p-4 lg:hidden">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard*') ? 'sidebar-link-active' : '' }}">Dashboard</a>
            <a href="{{ route('workers.index') }}" class="sidebar-link {{ request()->routeIs('workers.*') ? 'sidebar-link-active' : '' }}">Cari Tukang</a>
            <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'sidebar-link-active' : '' }}">Kategori</a>
            @if (Auth::user()->isCustomer())
                <a href="{{ route('service-requests.create') }}" class="sidebar-link {{ request()->routeIs('service-requests.create') ? 'sidebar-link-active' : '' }}">Buat Request</a>
            @endif
            @if (Auth::user()->isWorker())
                <a href="{{ route('dashboard.worker.open-requests') }}" class="sidebar-link {{ request()->routeIs('dashboard.worker.open-requests') ? 'sidebar-link-active' : '' }}">Request Terbuka</a>
                <a href="{{ route('worker-profile.edit') }}" class="sidebar-link {{ request()->routeIs('worker-profile.*') ? 'sidebar-link-active' : '' }}">Profil Jasa</a>
            @endif
            <div class="rounded-[1.35rem] bg-stone-50 p-4">
                <p class="text-sm font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                <p class="mt-1 text-xs uppercase tracking-[0.24em] text-slate-500">{{ Auth::user()->readable_type }}</p>
                <div class="mt-3 flex flex-col gap-2">
                    <a href="{{ route('profile.edit') }}" class="button-secondary w-full">Akun Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="button-primary w-full">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>
