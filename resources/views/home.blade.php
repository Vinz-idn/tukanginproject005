<x-layouts.marketing>
    <section class="hero-glow">
        <div class="shell-container section-shell relative">
            <div class="grid gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:items-center">
                <div class="relative">
                    <div class="glass-bar inline-flex items-center gap-3 px-4 py-2 text-xs font-semibold uppercase tracking-[0.3em] text-teal-700">
                        <span class="h-2 w-2 rounded-full bg-teal-500"></span>
                        Modern home service marketplace
                    </div>
                    <h1 class="mt-8 max-w-5xl font-['Outfit'] text-5xl font-black tracking-tight text-slate-950 sm:text-6xl lg:text-7xl">
                        Cari tukang terpercaya dengan pengalaman booking yang terasa premium.
                    </h1>
                    <p class="mt-6 max-w-3xl text-lg leading-8 text-slate-600">
                        Temukan jasa rumah berdasarkan kategori, lokasi, reputasi, dan harga mulai. Semua alur penting tetap ada: request layanan, pembayaran, dan rating dua arah.
                    </p>

                    <form action="{{ route('workers.index') }}" method="GET" class="panel mt-8 grid gap-4 p-5 lg:grid-cols-[1.1fr_0.9fr_0.8fr_auto]">
                        <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari tukang atau layanan" class="field-input">
                        <input type="text" name="location" value="{{ $filters['location'] }}" placeholder="Contoh: Karawang Barat" class="field-input">
                        <select name="category" class="field-input">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) $filters['category'] === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="button-primary w-full">Cari Tukang</button>
                    </form>

                    <div class="mt-6 flex flex-wrap gap-3">
                        @auth
                            @if (auth()->user()->isCustomer())
                                <a href="{{ route('service-requests.create') }}" class="button-primary">Buat Request</a>
                            @else
                                <a href="{{ route('dashboard') }}" class="button-primary">Buka Dashboard</a>
                            @endif
                        @else
                            <a href="{{ route('register') }}" class="button-primary">Buat Request</a>
                            <a href="{{ route('register') }}" class="button-secondary">Gabung Jadi Tukang</a>
                        @endauth
                    </div>

                    <div class="mt-8 grid gap-4 sm:grid-cols-3">
                        <div class="panel-pastel p-5">
                            <p class="metric-label">Kategori aktif</p>
                            <p class="metric-number">{{ $categories->count() }}</p>
                        </div>
                        <div class="panel-pastel p-5">
                            <p class="metric-label">Tukang unggulan</p>
                            <p class="metric-number">{{ $featuredWorkers->count() }}</p>
                        </div>
                        <div class="panel-pastel p-5">
                            <p class="metric-label">Metode bayar</p>
                            <p class="metric-number text-2xl sm:text-3xl">4 opsi</p>
                        </div>
                    </div>
                </div>

                <div class="grid gap-5 lg:grid-cols-[1.05fr_0.95fr]">
                    <div class="panel-contrast p-6">
                        <div class="flex items-center justify-between">
                            <span class="badge-dark">Request aktif</span>
                            <span class="text-sm text-slate-400">Live tracker</span>
                        </div>
                        <h2 class="mt-5 font-['Outfit'] text-3xl font-black">Perbaikan rumah utama</h2>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Pantau jadwal, pembayaran, dan progres order dalam satu tampilan yang jelas untuk pelanggan maupun tukang.</p>
                        <div class="mt-6 space-y-3">
                            <div class="rounded-[1.4rem] border border-white/10 bg-white/5 p-4">
                                <p class="text-xs uppercase tracking-[0.26em] text-slate-400">Jadwal</p>
                                <p class="mt-2 text-lg font-semibold">Hari ini, 14.00 WIB</p>
                            </div>
                            <div class="rounded-[1.4rem] border border-white/10 bg-white/5 p-4">
                                <p class="text-xs uppercase tracking-[0.26em] text-slate-400">Tipe layanan</p>
                                <p class="mt-2 text-lg font-semibold">AC, plafon, listrik</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div class="panel p-5">
                            <span class="badge-soft">Trust layer</span>
                            <h3 class="mt-4 font-['Outfit'] text-2xl font-black text-slate-950">Rating dua arah</h3>
                            <p class="mt-3 text-sm leading-7 text-slate-600">Pelanggan dan tukang sama-sama punya reputasi yang terlihat jelas sebelum order berikutnya.</p>
                        </div>
                        <div class="panel editorial-grid p-5">
                            <span class="badge-pastel">Pembayaran fleksibel</span>
                            <div class="mt-4 flex flex-wrap gap-2">
                                <span class="info-chip">Cash</span>
                                <span class="info-chip">Debit</span>
                                <span class="info-chip">Transfer</span>
                                <span class="info-chip">PayLater</span>
                            </div>
                            <p class="mt-4 text-sm leading-7 text-slate-600">Flow checkout tetap lengkap dan siap dipakai pada berbagai kebutuhan rumah tangga.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="shell-container pb-4">
        <div class="grid gap-4 md:grid-cols-4">
            <div class="panel p-5">
                <p class="metric-label">Verifikasi profil</p>
                <p class="mt-3 text-sm leading-7 text-slate-600">Tukang yang tampil publik berasal dari profil yang telah diverifikasi.</p>
            </div>
            <div class="panel p-5">
                <p class="metric-label">Rating dua arah</p>
                <p class="mt-3 text-sm leading-7 text-slate-600">Reputasi pelanggan dan tukang sama-sama tercatat setelah order selesai.</p>
            </div>
            <div class="panel p-5">
                <p class="metric-label">Pembayaran fleksibel</p>
                <p class="mt-3 text-sm leading-7 text-slate-600">Cash, debit, transfer, dan PayLater tetap tersedia sesuai alur existing.</p>
            </div>
            <div class="panel p-5">
                <p class="metric-label">Order lebih jelas</p>
                <p class="mt-3 text-sm leading-7 text-slate-600">Alamat, jadwal, harga, dan status permintaan layanan lebih mudah dibaca.</p>
            </div>
        </div>
    </section>

    <section class="shell-container section-shell">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="section-kicker">Kategori populer</p>
                <h2 class="section-title mt-3">Mulai dari layanan rumah yang paling sering dicari</h2>
            </div>
            <a href="{{ route('categories.index') }}" class="button-secondary hidden sm:inline-flex">Lihat Semua</a>
        </div>

        <div class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            @forelse ($categories as $category)
                <a href="{{ route('workers.index', ['category' => $category->id]) }}" class="market-card">
                    <span class="badge-soft">{{ strtoupper(substr($category->name, 0, 2)) }}</span>
                    <h3 class="mt-5 font-['Outfit'] text-2xl font-black text-slate-950">{{ $category->name }}</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $category->description }}</p>
                    <div class="mt-6 flex items-center justify-between text-sm">
                        <span class="text-slate-500">{{ $category->worker_profiles_count }} tukang aktif</span>
                        <span class="font-semibold text-slate-950">Jelajahi</span>
                    </div>
                </a>
            @empty
                <div class="empty-state md:col-span-2 xl:col-span-4">Belum ada kategori aktif.</div>
            @endforelse
        </div>
    </section>

    <section class="shell-container section-shell">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="section-kicker">Tukang pilihan</p>
                <h2 class="section-title mt-3">Profil yang paling siap menerima order</h2>
            </div>
            <a href="{{ route('workers.index') }}" class="button-secondary hidden sm:inline-flex">Lihat Direktori</a>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-3">
            @forelse ($featuredWorkers as $worker)
                <article class="market-card">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <span class="badge-soft">{{ $worker->serviceCategory?->name ?? 'Belum pilih kategori' }}</span>
                            <h3 class="mt-3 font-['Outfit'] text-2xl font-black text-slate-950">{{ $worker->user->name }}</h3>
                        </div>
                        @if ($worker->is_featured)
                            <span class="badge-pastel">Featured</span>
                        @endif
                    </div>

                    @php
                        $workerPhotoPath = $worker->photo_path ?? $worker->user?->photo_path;
                        $photoExists = $workerPhotoPath && \Storage::disk('public')->exists($workerPhotoPath);
                    @endphp
                    <div class="mt-5 flex h-56 items-center justify-center overflow-hidden rounded-[1.6rem] bg-stone-100">
                        @if ($photoExists)
                            <img src="{{ asset('storage/'.$workerPhotoPath) }}" alt="{{ $worker->user->name }}" class="h-full w-full object-cover">
                        @else
                            <span class="font-['Outfit'] text-6xl font-black text-teal-700">{{ strtoupper(substr($worker->user->name, 0, 1)) }}</span>
                        @endif
                    </div>

                    <p class="mt-4 text-sm leading-7 text-slate-600">{{ $worker->bio ?: 'Profil tukang ini sedang dilengkapi.' }}</p>

                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        <div class="panel-soft p-4">
                            <p class="text-xs uppercase tracking-[0.26em] text-slate-500">Area</p>
                            <p class="mt-2 font-semibold text-slate-950">{{ $worker->service_area ?: 'Belum diisi' }}</p>
                        </div>
                        <div class="panel-soft p-4">
                            <p class="text-xs uppercase tracking-[0.26em] text-slate-500">Harga mulai</p>
                            <p class="mt-2 font-semibold text-slate-950">Rp{{ number_format($worker->starting_price, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2">
                        @forelse ($worker->serviceOfferings->take(3) as $offering)
                            <span class="info-chip">{{ $offering->title }}</span>
                        @empty
                            <span class="text-sm text-slate-500">Belum ada layanan spesifik ditambahkan.</span>
                        @endforelse
                    </div>

                    <div class="mt-6 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ number_format((float) $worker->rating, 1) }}/5</p>
                            <p class="text-sm text-slate-500">{{ $worker->rating_count }} ulasan</p>
                        </div>
                        <a href="{{ route('workers.show', $worker) }}" class="button-secondary">Lihat Profil</a>
                    </div>
                </article>
            @empty
                <div class="empty-state lg:col-span-3">Belum ada profil tukang yang tampil di landing page.</div>
            @endforelse
        </div>
    </section>

    <section id="cara-kerja" class="shell-container section-shell">
        <div class="grid gap-6 lg:grid-cols-4">
            <div class="panel p-6">
                <p class="section-kicker">01</p>
                <h3 class="mt-4 font-['Outfit'] text-2xl font-black text-slate-950">Pilih tukang</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Cari berdasarkan kategori, area layanan, rating, dan harga mulai.</p>
            </div>
            <div class="panel p-6">
                <p class="section-kicker">02</p>
                <h3 class="mt-4 font-['Outfit'] text-2xl font-black text-slate-950">Buat request</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Isi kebutuhan, alamat, jadwal, dan estimasi budget tanpa mengubah flow existing.</p>
            </div>
            <div class="panel p-6">
                <p class="section-kicker">03</p>
                <h3 class="mt-4 font-['Outfit'] text-2xl font-black text-slate-950">Konfirmasi & bayar</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Pembayaran fleksibel dan trigger Midtrans tetap tersedia dari halaman request.</p>
            </div>
            <div class="panel p-6">
                <p class="section-kicker">04</p>
                <h3 class="mt-4 font-['Outfit'] text-2xl font-black text-slate-950">Pekerjaan selesai</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Tutup order dengan rating dua arah yang membangun kepercayaan marketplace.</p>
            </div>
        </div>
    </section>

    <section class="shell-container pb-16">
        <div class="panel-contrast grid gap-8 p-8 lg:grid-cols-[1fr_auto] lg:items-center lg:p-10">
            <div>
                <p class="section-kicker text-teal-200">Siap mulai?</p>
                <h2 class="mt-4 font-['Outfit'] text-4xl font-black">Cari tukang sekarang atau buat request pertamamu.</h2>
                <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300">Semua fitur inti tetap dipertahankan, hanya tampilannya yang sekarang lebih modern, lebih terpercaya, dan lebih mudah dipahami.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('workers.index') }}" class="button-accent">Cari Tukang</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="button-secondary border-white/20 bg-white/10 text-white hover:bg-white/15">Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="button-secondary border-white/20 bg-white/10 text-white hover:bg-white/15">Gabung Sekarang</a>
                @endauth
            </div>
        </div>
    </section>
</x-layouts.marketing>
