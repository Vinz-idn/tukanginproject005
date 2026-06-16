<aside class="panel hidden h-fit p-4 xl:block">
    <div class="rounded-[1.5rem] bg-slate-950 p-5 text-white">
        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-teal-200">Admin console</p>
        <h2 class="mt-3 font-['Outfit'] text-2xl font-black">Tukangin Ops</h2>
        <p class="mt-2 text-sm leading-6 text-slate-300">Pantau request, verifikasi tukang, dan jaga kualitas marketplace.</p>
    </div>

    <nav class="mt-4 space-y-2">
        <a href="{{ route('dashboard.admin') }}" class="sidebar-link {{ request()->routeIs('dashboard.admin') ? 'sidebar-link-active' : '' }}">
            <span>Dashboard</span>
            <span class="text-xs">01</span>
        </a>
        <a href="{{ route('admin.requests.index') }}" class="sidebar-link {{ request()->routeIs('admin.requests.*') ? 'sidebar-link-active' : '' }}">
            <span>Kelola Request</span>
            <span class="text-xs">02</span>
        </a>
        <a href="{{ route('admin.workers.index') }}" class="sidebar-link {{ request()->routeIs('admin.workers.*') ? 'sidebar-link-active' : '' }}">
            <span>Kelola Tukang</span>
            <span class="text-xs">03</span>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'sidebar-link-active' : '' }}">
            <span>Kelola Kategori</span>
            <span class="text-xs">04</span>
        </a>
    </nav>
</aside>
