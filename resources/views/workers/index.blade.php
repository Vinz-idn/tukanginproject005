<x-layouts.marketing>
    <section class="shell-container section-shell">
        <div class="grid gap-8 xl:grid-cols-[320px_minmax(0,1fr)]">
            <aside class="space-y-6">
                <div class="panel p-7">
                    <p class="section-kicker">Direktori tukang</p>
                    <h1 class="mt-4 page-title">Bandingkan tukang dengan reputasi, area kerja, dan layanan yang jelas.</h1>
                    <p class="page-subtitle">Gunakan filter yang sudah ada untuk menemukan partner jasa paling relevan tanpa mengubah mekanisme pencarian backend.</p>
                </div>

                <form action="{{ route('workers.index') }}" method="GET" class="panel p-7">
                    <div>
                        <label class="field-label" for="search">Cari tukang atau jasa</label>
                        <input id="search" type="text" name="search" value="{{ $filters['search'] }}" placeholder="Contoh: service AC" class="field-input">
                    </div>
                    <div class="mt-4">
                        <label class="field-label" for="location">Area layanan</label>
                        <input id="location" type="text" name="location" value="{{ $filters['location'] }}" placeholder="Contoh: Bekasi Selatan" class="field-input">
                    </div>
                    <div class="mt-4">
                        <label class="field-label" for="category">Kategori</label>
                        <select id="category" name="category" class="field-input">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) $filters['category'] === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mt-6 flex gap-3">
                        <button class="button-primary flex-1">Terapkan Filter</button>
                        <a href="{{ route('workers.index') }}" class="button-secondary">Reset</a>
                    </div>
                </form>
            </aside>

            <div class="space-y-6">
                <div class="grid gap-4 md:grid-cols-3">
                    <div class="metric-card">
                        <p class="metric-label">Profil tampil</p>
                        <p class="metric-number">{{ $workers->total() }}</p>
                    </div>
                    <div class="metric-card">
                        <p class="metric-label">Kategori tersedia</p>
                        <p class="metric-number">{{ $categories->count() }}</p>
                    </div>
                    <div class="metric-card">
                        <p class="metric-label">Mode pemesanan</p>
                        <p class="metric-number text-2xl sm:text-3xl">Multi jasa</p>
                    </div>
                </div>

                <div class="panel flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">{{ $workers->total() }} hasil ditemukan</p>
                        <p class="mt-1 text-sm text-slate-500">Semua hasil di bawah mempertahankan filter kategori dan lokasi yang sudah ada.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="info-chip">Verified first</span>
                        <span class="info-chip">Cards premium</span>
                        <span class="info-chip">Mobile-friendly</span>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2 2xl:grid-cols-3">
                    @forelse ($workers as $worker)
                        <article class="market-card">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <span class="badge-soft">{{ $worker->serviceCategory?->name ?? 'Kategori belum dipilih' }}</span>
                                    <h2 class="mt-3 font-['Outfit'] text-2xl font-black text-slate-950">{{ $worker->user->name }}</h2>
                                </div>
                                <span class="status-pill {{ $worker->verification_status === 'verified' ? 'status-completed' : 'status-reviewed' }}">
                                    {{ ucfirst($worker->verification_status) }}
                                </span>
                            </div>

                            @php
                                $workerPhotoPath = $worker->photo_path ?? $worker->user?->photo_path;
                                $photoExists = $workerPhotoPath && \Storage::disk('public')->exists($workerPhotoPath);
                            @endphp
                            <div class="mt-5 flex h-52 items-center justify-center overflow-hidden rounded-[1.6rem] bg-stone-100">
                                @if ($photoExists)
                                    <img src="{{ asset('storage/'.$workerPhotoPath) }}" alt="{{ $worker->user->name }}" class="h-full w-full object-cover">
                                @else
                                    <span class="font-['Outfit'] text-6xl font-black text-teal-700">{{ strtoupper(substr($worker->user->name, 0, 1)) }}</span>
                                @endif
                            </div>

                            <p class="mt-4 text-sm leading-7 text-slate-600">{{ $worker->bio ?: 'Tukang ini belum menambahkan bio detail.' }}</p>

                            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                                <div class="panel-soft p-4">
                                    <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Area layanan</p>
                                    <p class="mt-2 font-semibold text-slate-950">{{ $worker->service_area ?: 'Belum diisi' }}</p>
                                </div>
                                <div class="panel-soft p-4">
                                    <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Pengalaman</p>
                                    <p class="mt-2 font-semibold text-slate-950">{{ $worker->years_experience }} tahun</p>
                                </div>
                            </div>

                            <div class="mt-4 flex flex-wrap gap-2">
                                @forelse ($worker->serviceOfferings->take(3) as $offering)
                                    <span class="info-chip">{{ $offering->title }}</span>
                                @empty
                                    <span class="text-sm text-slate-500">Belum ada layanan spesifik.</span>
                                @endforelse
                            </div>

                            <div class="mt-6 flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">Mulai Rp{{ number_format($worker->starting_price, 0, ',', '.') }}</p>
                                    <p class="text-sm text-slate-500">{{ number_format((float) $worker->rating, 1) }}/5 dari {{ $worker->rating_count }} review</p>
                                </div>
                                <a href="{{ route('workers.show', $worker) }}" class="button-secondary">Lihat Profil</a>
                            </div>
                        </article>
                    @empty
                        <div class="empty-state md:col-span-2 2xl:col-span-3">Belum ada tukang yang cocok dengan filter ini.</div>
                    @endforelse
                </div>

                <div class="pt-2">
                    {{ $workers->links() }}
                </div>
            </div>
        </div>
    </section>
</x-layouts.marketing>
