<x-layouts.marketing>
    <section class="shell-container section-shell">
        <div class="grid gap-8 xl:grid-cols-[minmax(0,1fr)_360px]">
            <div class="space-y-6">
                <div class="panel overflow-hidden p-6 sm:p-8">
                    <div class="grid gap-6 lg:grid-cols-[320px_minmax(0,1fr)] lg:items-start">
                        @php
                            $workerPhotoPath = $workerProfile->photo_path ?? $workerProfile->user?->photo_path;
                            $photoExists = $workerPhotoPath && \Storage::disk('public')->exists($workerPhotoPath);
                        @endphp
                        <div class="flex h-80 items-center justify-center overflow-hidden rounded-[2rem] bg-stone-100">
                            @if ($photoExists)
                                <img src="{{ asset('storage/'.$workerPhotoPath) }}" alt="{{ $workerProfile->user->name }}" class="h-full w-full object-cover">
                            @else
                                <span class="font-['Outfit'] text-8xl font-black text-teal-700">{{ strtoupper(substr($workerProfile->user->name, 0, 1)) }}</span>
                            @endif
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="badge-soft">{{ $workerProfile->serviceCategory?->name ?? 'Kategori belum dipilih' }}</span>
                                <span class="status-pill {{ $workerProfile->verification_status === 'verified' ? 'status-completed' : 'status-reviewed' }}">
                                    {{ ucfirst($workerProfile->verification_status) }}
                                </span>
                                @if ($workerProfile->is_featured)
                                    <span class="badge-pastel">Featured</span>
                                @endif
                            </div>

                            <h1 class="mt-5 font-['Outfit'] text-4xl font-black tracking-tight text-slate-950 sm:text-5xl">{{ $workerProfile->user->name }}</h1>
                            <p class="mt-4 max-w-3xl text-base leading-8 text-slate-600">{{ $workerProfile->bio ?: 'Profil tukang ini masih dalam proses dilengkapi.' }}</p>

                            <div class="mt-6 flex flex-wrap gap-2">
                                <span class="info-chip">{{ number_format((float) $workerProfile->rating, 1) }}/5 rating</span>
                                <span class="info-chip">{{ $workerProfile->rating_count }} ulasan</span>
                                <span class="info-chip">{{ $completedRequestsCount }} order selesai</span>
                            </div>

                            <div class="mt-8 grid grid-cols-[repeat(auto-fit,minmax(10.5rem,1fr))] gap-3">
                                <div class="panel-soft min-w-0 p-4">
                                    <p class="text-xs uppercase leading-5 tracking-[0.18em] text-slate-500">Area</p>
                                    <p class="mt-2 font-semibold text-slate-950">{{ $workerProfile->service_area ?: 'Belum diisi' }}</p>
                                </div>
                                <div class="panel-soft min-w-0 p-4">
                                    <p class="text-xs uppercase leading-5 tracking-[0.18em] text-slate-500">Pengalaman</p>
                                    <p class="mt-2 font-semibold text-slate-950">{{ $workerProfile->years_experience }} tahun</p>
                                </div>
                                <div class="panel-soft min-w-0 p-4">
                                    <p class="text-xs uppercase leading-5 tracking-[0.18em] text-slate-500">Harga awal</p>
                                    <p class="mt-2 font-semibold text-slate-950">Rp{{ number_format($workerProfile->starting_price, 0, ',', '.') }}</p>
                                </div>
                                <div class="panel-soft min-w-0 p-4">
                                    <p class="text-xs uppercase leading-5 tracking-[0.18em] text-slate-500">Kapasitas aktif</p>
                                    <p class="mt-2 font-semibold text-slate-950">{{ $workerProfile->max_active_orders }} order</p>
                                </div>
                            </div>

                            <div class="mt-8 flex flex-wrap gap-3">
                                @auth
                                    @if (auth()->user()->isCustomer())
                                        <a href="{{ route('service-requests.create', ['worker' => $workerProfile->id]) }}" class="button-primary">Pesan Tukang Ini</a>
                                    @else
                                        <a href="{{ route('dashboard') }}" class="button-secondary">Kembali ke Dashboard</a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="button-primary">Masuk untuk Memesan</a>
                                @endauth
                                <a href="{{ route('workers.index') }}" class="button-secondary">Kembali ke Direktori</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel p-8">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="section-kicker">Layanan aktif</p>
                            <h2 class="section-title mt-3 text-2xl sm:text-3xl">Tukang ini siap menangani beberapa jenis pekerjaan</h2>
                        </div>
                        <span class="badge-soft shrink-0">{{ $workerProfile->serviceOfferings->count() }} layanan</span>
                    </div>

                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        @forelse ($workerProfile->serviceOfferings as $offering)
                            <article class="panel-soft p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h3 class="font-semibold text-slate-900">{{ $offering->title }}</h3>
                                        <p class="mt-1 text-sm text-slate-500">{{ $offering->serviceCategory->name }}</p>
                                    </div>
                                    @if ($offering->is_active)
                                        <span class="badge-soft">Aktif</span>
                                    @endif
                                </div>
                                <p class="mt-3 text-sm leading-7 text-slate-600">{{ $offering->description ?: 'Deskripsi layanan sedang dilengkapi.' }}</p>
                                <div class="mt-4 flex items-center justify-between text-sm">
                                    <span class="price-pill">Rp{{ number_format($offering->base_price, 0, ',', '.') }}</span>
                                    <span class="text-slate-500">{{ $offering->estimated_duration ?: 'Durasi fleksibel' }}</span>
                                </div>
                            </article>
                        @empty
                            <div class="empty-state md:col-span-2">Belum ada layanan spesifik yang diatur pada profil ini.</div>
                        @endforelse
                    </div>
                </div>

                <div class="panel p-8">
                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <p class="section-kicker">Galeri kerja</p>
                            <h2 class="section-title mt-3 text-2xl sm:text-3xl">Hasil pekerjaan sebelumnya</h2>
                        </div>
                        <span class="badge-soft">{{ $workerProfile->galleries->count() }} foto</span>
                    </div>

                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        @forelse ($workerProfile->galleries as $gallery)
                            <article class="panel-soft overflow-hidden p-4">
                                @if ($gallery->image_path && \Storage::disk('public')->exists($gallery->image_path))
                                    <img src="{{ asset('storage/'.$gallery->image_path) }}" alt="{{ $gallery->title ?: $workerProfile->user->name }}" class="h-56 w-full rounded-[1.5rem] object-cover">
                                @else
                                    <div class="flex h-56 w-full items-center justify-center rounded-[1.5rem] bg-stone-100">
                                        <span class="font-['Outfit'] text-sm font-semibold text-slate-400">Gambar tidak ditemukan</span>
                                    </div>
                                @endif
                                <h3 class="mt-4 font-semibold text-slate-900">{{ $gallery->title ?: 'Tanpa judul' }}</h3>
                                <p class="mt-2 text-sm leading-7 text-slate-600">{{ $gallery->description ?: 'Belum ada deskripsi.' }}</p>
                            </article>
                        @empty
                            <div class="empty-state md:col-span-2">Galeri kerja belum tersedia.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="space-y-6 xl:sticky xl:top-28 xl:self-start">
                <div class="panel-contrast p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-teal-200">Ringkasan booking</p>
                    <h2 class="mt-4 font-['Outfit'] text-3xl font-black">Siap dipesan</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-300">Gunakan panel ini sebagai keputusan cepat sebelum membuka form request layanan.</p>
                    <div class="mt-6 space-y-3">
                        <div class="rounded-[1.3rem] border border-white/10 bg-white/5 p-4">
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-400">Status verifikasi</p>
                            <p class="mt-2 font-semibold">{{ ucfirst($workerProfile->verification_status) }}</p>
                        </div>
                        <div class="rounded-[1.3rem] border border-white/10 bg-white/5 p-4">
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-400">Harga mulai</p>
                            <p class="mt-2 font-semibold">Rp{{ number_format($workerProfile->starting_price, 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-[1.3rem] border border-white/10 bg-white/5 p-4">
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-400">Area layanan</p>
                            <p class="mt-2 font-semibold">{{ $workerProfile->service_area ?: 'Belum diisi' }}</p>
                        </div>
                    </div>
                    <div class="mt-6">
                        @auth
                            @if (auth()->user()->isCustomer())
                                <a href="{{ route('service-requests.create', ['worker' => $workerProfile->id]) }}" class="button-accent w-full">Pesan Sekarang</a>
                            @else
                                <a href="{{ route('dashboard') }}" class="button-secondary w-full border-white/20 bg-white/10 text-white hover:bg-white/15">Buka Dashboard</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="button-accent w-full">Masuk untuk Memesan</a>
                        @endauth
                    </div>
                </div>

                <div class="panel p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="section-kicker">Review pelanggan</p>
                            <h2 class="mt-3 font-['Outfit'] text-2xl font-black text-slate-950">Komentar performa tukang</h2>
                        </div>
                        <span class="badge-pastel">{{ $customerReviews->count() }} review</span>
                    </div>

                    <div class="mt-5 space-y-4">
                        @forelse ($customerReviews as $review)
                            <article class="review-card">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <h3 class="font-semibold text-slate-900">{{ $review->reviewer->name }}</h3>
                                        <p class="mt-1 text-sm text-slate-500">{{ $review->created_at->translatedFormat('d M Y') }}</p>
                                    </div>
                                    <span class="badge-soft">{{ number_format((float) $review->rating, 1) }}/5</span>
                                </div>
                                <div class="mt-3 grid grid-cols-2 gap-2 text-sm text-slate-600">
                                    <p>Kualitas: {{ $review->quality_rating ?? '-' }}/5</p>
                                    <p>Komunikasi: {{ $review->communication_rating ?? '-' }}/5</p>
                                    <p>Ketepatan: {{ $review->timeliness_rating ?? '-' }}/5</p>
                                    <p>Sikap: {{ $review->attitude_rating ?? '-' }}/5</p>
                                </div>
                                <p class="mt-3 text-sm leading-7 text-slate-600">{{ $review->comment ?: 'Pelanggan tidak meninggalkan komentar tambahan.' }}</p>
                            </article>
                        @empty
                            <div class="empty-state">Belum ada review pelanggan untuk profil ini.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.marketing>
