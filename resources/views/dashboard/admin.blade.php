<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="section-kicker">Dashboard admin</p>
                <h1 class="page-title mt-3">Pantau aktivitas marketplace dan tindak area operasional utama dengan cepat.</h1>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.categories.index') }}" class="button-secondary">Kelola Kategori</a>
                <a href="{{ route('admin.workers.index') }}" class="button-secondary">Kelola Tukang</a>
                <a href="{{ route('admin.requests.index') }}" class="button-primary">Kelola Request</a>
            </div>
        </div>
    </x-slot>

    <div>
        <x-flash-message />

        <div class="grid gap-6 md:grid-cols-2 2xl:grid-cols-4">
            <div class="metric-card"><p class="metric-label">Pelanggan</p><p class="metric-number">{{ $stats['customers'] }}</p></div>
            <div class="metric-card"><p class="metric-label">Tukang</p><p class="metric-number">{{ $stats['workers'] }}</p></div>
            <div class="metric-card"><p class="metric-label">Request</p><p class="metric-number">{{ $stats['requests'] }}</p></div>
            <div class="metric-card"><p class="metric-label">Kategori</p><p class="metric-number">{{ $stats['categories'] }}</p></div>
        </div>

        <div class="mt-6 panel-contrast p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-teal-200">Operational alerts</p>
                    <h2 class="mt-3 font-['Outfit'] text-3xl font-black">Fokus hari ini</h2>
                    <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">Gunakan dashboard ini untuk memantau request baru, verifikasi tukang, dan pertumbuhan user tanpa keluar dari console utama.</p>
                </div>
                <div class="grid gap-3 sm:grid-cols-3 lg:w-[420px]">
                    <div class="rounded-[1.35rem] border border-white/10 bg-white/5 p-4">
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-400">Request terbaru</p>
                        <p class="mt-2 text-2xl font-bold">{{ $recentRequests->count() }}</p>
                    </div>
                    <div class="rounded-[1.35rem] border border-white/10 bg-white/5 p-4">
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-400">Tukang terbaru</p>
                        <p class="mt-2 text-2xl font-bold">{{ $recentWorkers->count() }}</p>
                    </div>
                    <div class="rounded-[1.35rem] border border-white/10 bg-white/5 p-4">
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-400">User terbaru</p>
                        <p class="mt-2 text-2xl font-bold">{{ $recentUsers->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 grid gap-6 xl:grid-cols-3">
            <section class="table-shell xl:col-span-2">
                <div class="table-toolbar">
                    <h2 class="text-xl font-black text-slate-900">Request terbaru</h2>
                </div>
                <div class="px-5 sm:px-6">
                    @forelse ($recentRequests as $serviceRequest)
                        <div class="border-t border-stone-200 py-5 first:border-t-0">
                            <div class="flex flex-wrap items-center gap-3">
                                <h3 class="text-lg font-semibold text-slate-900">{{ $serviceRequest->title }}</h3>
                                <span class="status-pill status-{{ $serviceRequest->status }}">{{ ucfirst($serviceRequest->status) }}</span>
                            </div>
                            <p class="text-sm text-slate-500">{{ $serviceRequest->customer->name }} • {{ $serviceRequest->serviceCategory->name }} • {{ $serviceRequest->location }}</p>
                        </div>
                    @empty
                        <div class="p-10 text-center text-slate-500">Belum ada request masuk.</div>
                    @endforelse
                </div>
            </section>

            <section class="space-y-6">
                <div class="panel p-6">
                    <h2 class="text-lg font-black text-slate-900">Tukang terbaru</h2>
                    <div class="mt-4 space-y-4">
                        @forelse ($recentWorkers as $worker)
                            <div class="panel-soft p-4">
                                <p class="font-semibold text-slate-900">{{ $worker->user->name }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $worker->serviceCategory?->name ?? 'Belum pilih kategori' }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada tukang baru.</p>
                        @endforelse
                    </div>
                </div>

                <div class="panel p-6">
                    <h2 class="text-lg font-black text-slate-900">User terbaru</h2>
                    <div class="mt-4 space-y-4">
                        @foreach ($recentUsers as $user)
                            <div class="panel-soft flex items-center justify-between gap-4 p-4">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $user->name }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $user->email }}</p>
                                </div>
                                <span class="badge-soft">{{ $user->readable_type }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
