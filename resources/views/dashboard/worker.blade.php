<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="section-kicker">Dashboard tukang</p>
                <h1 class="page-title mt-3">Kelola peluang order, layanan aktif, dan performa profil dari satu dashboard operasional.</h1>
            </div>
            <div class="flex shrink-0 items-center gap-3">
                <a href="{{ route('worker-profile.edit') }}" class="button-primary whitespace-nowrap">Edit profil jasa</a>
            </div>
        </div>
    </x-slot>

    <div class="shell-container">
        <x-flash-message />

        <div class="grid gap-6 xl:grid-cols-[360px_minmax(0,1fr)]">
            <aside class="space-y-6">
                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-1">
                    <div class="metric-card">
                        <p class="metric-label">Request aktif</p>
                        <p class="metric-number">{{ $incomingRequests->whereIn('status', ['assigned', 'reviewed', 'submitted'])->count() }}</p>
                    </div>
                    <div class="metric-card">
                        <p class="metric-label">Layanan aktif</p>
                        <p class="metric-number">{{ $workerProfile->serviceOfferings->count() }}</p>
                    </div>
                </div>

                <div class="panel p-6">
                    <p class="section-kicker">{{ $workerProfile->serviceCategory?->name ?? 'Profil dasar' }}</p>
                    <h2 class="mt-3 font-['Outfit'] text-2xl font-black text-slate-900">{{ auth()->user()->name }}</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $workerProfile->bio ?: 'Lengkapi bio agar pelanggan lebih cepat memahami keahlianmu.' }}</p>
                    <div class="mt-6 grid gap-3">
                        <div class="panel-soft p-4">
                            <p class="text-sm text-slate-500">Area layanan</p>
                            <p class="mt-1 font-semibold text-slate-900">{{ $workerProfile->service_area ?: 'Belum diisi' }}</p>
                        </div>
                        <div class="panel-soft p-4">
                            <p class="text-sm text-slate-500">Status verifikasi</p>
                            <p class="mt-1 font-semibold text-slate-900">{{ ucfirst($workerProfile->verification_status) }}</p>
                        </div>
                        <div class="panel-soft p-4">
                            <p class="text-sm text-slate-500">Tarif mulai</p>
                            <p class="mt-1 font-semibold text-slate-900">Rp{{ number_format($workerProfile->starting_price, 0, ',', '.') }}</p>
                        </div>
                        <div class="panel-soft p-4">
                            <p class="text-sm text-slate-500">Rating profil</p>
                            <p class="mt-1 font-semibold text-slate-900">{{ number_format((float) $workerProfile->rating, 1) }}/5 dari {{ $workerProfile->rating_count }} review</p>
                        </div>
                    </div>
                </div>

                <div class="panel p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="font-['Outfit'] text-xl font-black text-slate-900">Layanan aktif</h3>
                        <span class="badge-soft">{{ $workerProfile->serviceOfferings->count() }}</span>
                    </div>
                    <div class="mt-4 space-y-3">
                        @forelse ($workerProfile->serviceOfferings as $offering)
                            <div class="panel-soft p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="font-semibold text-slate-900">{{ $offering->title }}</p>
                                    <span class="text-sm text-slate-500">{{ $offering->estimated_duration ?: 'Fleksibel' }}</span>
                                </div>
                                <p class="mt-2 text-sm text-slate-500">{{ $offering->serviceCategory->name }} • Rp{{ number_format($offering->base_price, 0, ',', '.') }}</p>
                            </div>
                        @empty
                            <div class="empty-state">Belum ada layanan aktif pada profil ini.</div>
                        @endforelse
                    </div>
                </div>
            </aside>

            <section class="space-y-6">
                <div class="panel-contrast p-6">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-teal-200">Opportunity panel</p>
                            <h2 class="mt-3 font-['Outfit'] text-3xl font-black">Request terbuka menunggu diambil</h2>
                            <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">Masuk ke halaman request terbuka untuk mengambil order yang belum punya tukang, lalu update status dari dashboard ini.</p>
                        </div>
                        <a href="{{ route('dashboard.worker.open-requests') }}" class="button-accent whitespace-nowrap">Lihat Request Terbuka</a>
                    </div>
                </div>

                <div class="table-shell">
                    <div class="table-toolbar">
                        <h2 class="font-['Outfit'] text-2xl font-black text-slate-900">Request yang kamu ambil</h2>
                        <p class="mt-1 text-sm text-slate-500">Setujui, selesaikan, atau tolak pelanggan melalui panel aksi di tiap kartu request.</p>
                    </div>

                    <div class="px-5 sm:px-6">
                        @forelse ($incomingRequests as $serviceRequest)
                            <div class="border-t border-stone-200 py-5 first:border-t-0">
                                <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_20rem] xl:items-start xl:gap-8">
                                    <div class="space-y-3">
                                        <div class="flex flex-wrap items-center gap-3">
                                            <h3 class="font-['Outfit'] text-xl font-black text-slate-900">{{ $serviceRequest->title }}</h3>
                                            <span class="status-pill status-{{ $serviceRequest->status }}">{{ ucfirst($serviceRequest->status) }}</span>
                                            @if ($serviceRequest->customer->customer_rating < 3)
                                                <span class="badge-pastel">Perlu review pelanggan</span>
                                            @endif
                                        </div>
                                        <p class="text-sm text-slate-500">
                                            Dari {{ $serviceRequest->customer->name }} • Rating pelanggan {{ number_format((float) $serviceRequest->customer->customer_rating, 1) }}/5 • {{ $serviceRequest->serviceCategory->name }}
                                        </p>
                                        <p class="text-sm leading-7 text-slate-600">{{ $serviceRequest->description }}</p>
                                        <div class="grid gap-3 text-sm md:grid-cols-2">
                                            <div class="panel-soft p-4">
                                                <p class="text-slate-500">Lokasi</p>
                                                <p class="mt-1 font-semibold text-slate-900">{{ $serviceRequest->location }}</p>
                                            </div>
                                            <div class="panel-soft p-4">
                                                <p class="text-slate-500">Pembayaran</p>
                                                <p class="mt-1 font-semibold capitalize text-slate-900">{{ str_replace('_', ' ', $serviceRequest->payment_method) }} • {{ $serviceRequest->payment_status }}</p>
                                            </div>
                                        </div>
                                        @if ($serviceRequest->userAddress)
                                            <p class="text-sm text-slate-500">Alamat tersimpan: {{ $serviceRequest->userAddress->label }} • {{ $serviceRequest->userAddress->city }}</p>
                                        @endif
                                    </div>

                                    <form action="{{ route('worker-requests.update', $serviceRequest) }}" method="POST" class="flex w-full flex-col gap-3">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="field-input">
                                            @foreach ($requestStatuses as $status)
                                                <option value="{{ $status }}" @selected($serviceRequest->status === $status)>{{ ucfirst($status) }}</option>
                                            @endforeach
                                        </select>
                                        <select name="payment_status" class="field-input">
                                            <option value="pending" @selected($serviceRequest->payment_status === 'pending')>Payment pending</option>
                                            <option value="paid" @selected($serviceRequest->payment_status === 'paid')>Payment paid</option>
                                            <option value="failed" @selected($serviceRequest->payment_status === 'failed')>Payment failed</option>
                                        </select>
                                        <textarea name="cancellation_reason" class="field-input min-h-24" placeholder="Isi alasan jika request ditolak atau dibatalkan.">{{ old('cancellation_reason') }}</textarea>
                                        <button type="submit" class="button-primary w-full">Update status</button>
                                        <a href="{{ route('service-requests.show', $serviceRequest) }}" class="button-secondary w-full">Lihat detail</a>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="p-10 text-center text-slate-500">Belum ada request yang diarahkan ke profilmu.</div>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
