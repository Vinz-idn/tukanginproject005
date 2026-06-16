<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="section-kicker">Dashboard pelanggan</p>
                <h1 class="page-title mt-3">Kelola pesanan, pembayaran, dan alamatmu dari satu workspace yang lebih rapi.</h1>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('service-requests.create') }}" class="button-primary">Buat request baru</a>
            </div>
        </div>
    </x-slot>

    <div class="shell-container">
        <x-flash-message />

        <div class="grid items-start gap-6 xl:grid-cols-[0.95fr_1.05fr]">
            <section class="space-y-6">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="metric-card">
                        <p class="metric-label">Total request</p>
                        <p class="metric-number">{{ $requests->count() }}</p>
                    </div>
                    <div class="metric-card">
                        <p class="metric-label">Rating pelanggan</p>
                        <p class="metric-number">{{ number_format((float) $customer->customer_rating, 1) }}</p>
                    </div>
                    <div class="metric-card">
                        <p class="metric-label">Masih aktif</p>
                        <p class="metric-number">{{ $requests->whereIn('status', ['submitted', 'reviewed', 'assigned'])->count() }}</p>
                    </div>
                    <div class="metric-card">
                        <p class="metric-label">Alamat tersimpan</p>
                        <p class="metric-number">{{ $addresses->count() }}</p>
                    </div>
                </div>

                <div class="panel-contrast p-6">
                    <div class="grid gap-5">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-teal-200">Butuh perhatian</p>
                            <h2 class="mt-3 max-w-xl font-['Outfit'] text-3xl font-black leading-tight">Aksi tercepat untuk hari ini</h2>
                            <p class="mt-3 max-w-xl text-sm leading-7 text-slate-300">Fokus utama dashboard customer adalah request aktif, pembayaran pending, dan akses cepat ke alamat checkout.</p>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div class="min-w-0 rounded-[1.35rem] border border-white/10 bg-white/5 p-4">
                                <p class="text-xs uppercase leading-5 tracking-[0.18em] text-slate-400">Request aktif</p>
                                <p class="mt-2 text-2xl font-bold text-white">{{ $requests->whereIn('status', ['submitted', 'reviewed', 'assigned'])->count() }}</p>
                            </div>
                            <div class="min-w-0 rounded-[1.35rem] border border-white/10 bg-white/5 p-4">
                                <p class="text-xs uppercase leading-5 tracking-[0.18em] text-slate-400">Pembayaran pending</p>
                                <p class="mt-2 text-2xl font-bold text-white">{{ $requests->where('payment_status', 'pending')->count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel p-6">
                    <div>
                        <p class="section-kicker">Alamat pelanggan</p>
                        <div class="mt-2 flex items-start justify-between gap-4">
                            <h2 class="mt-1 font-['Outfit'] text-2xl font-black text-slate-900">Alamat yang siap dipakai untuk checkout berbeda</h2>
                            <span class="inline-flex min-h-12 min-w-16 shrink-0 flex-col items-center justify-center rounded-2xl bg-teal-50 px-3 text-center text-teal-800">
                                <span class="font-['Outfit'] text-lg font-black leading-none">{{ $addresses->count() }}</span>
                                <span class="mt-1 text-xs font-semibold leading-none">alamat</span>
                            </span>
                        </div>
                    </div>

                    <div class="mt-5 grid gap-4">
                        @forelse ($addresses as $address)
                            <article class="panel-soft p-5">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <div class="flex items-center gap-3">
                                            <h3 class="font-semibold text-slate-900">{{ $address->label }}</h3>
                                            @if ($address->is_primary)
                                                <span class="badge-pastel">Utama</span>
                                            @endif
                                        </div>
                                        <p class="mt-2 text-sm text-slate-500">{{ $address->recipient_name }} • {{ $address->phone_number }}</p>
                                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $address->full_address }}, {{ $address->city }} {{ $address->postal_code }}</p>
                                        @if ($address->notes)
                                            <p class="mt-2 text-sm text-slate-500">Catatan: {{ $address->notes }}</p>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="empty-state">Belum ada alamat tersimpan. Form request tetap bisa memakai alamat manual pada kolom lokasi.</div>
                        @endforelse
                    </div>
                </div>
            </section>

            <section class="table-shell self-start">
                <div class="table-toolbar">
                    <h2 class="font-['Outfit'] text-2xl font-black text-slate-900">Pesanan layanan</h2>
                    <p class="mt-1 text-sm text-slate-500">Status kerja, pembayaran, dan alamat tujuan diringkas agar tindakan berikutnya mudah terlihat.</p>
                </div>

                <div class="px-5 sm:px-6">
                    @forelse ($requests as $serviceRequest)
                        <article class="border-t border-stone-200 py-5 first:border-t-0">
                            <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_18rem] lg:items-start lg:gap-8">
                                <div class="space-y-3">
                                    <div class="flex flex-wrap items-center gap-3">
                                        <h3 class="font-['Outfit'] text-xl font-black text-slate-900">{{ $serviceRequest->title }}</h3>
                                        <span class="status-pill status-{{ $serviceRequest->status }}">{{ ucfirst($serviceRequest->status) }}</span>
                                    </div>
                                    <p class="text-sm text-slate-500">{{ $serviceRequest->serviceCategory->name }} • {{ $serviceRequest->location }}</p>
                                    <div class="grid gap-3 text-sm sm:grid-cols-2">
                                        <div class="panel-soft p-4">
                                            <p class="text-slate-500">Tukang</p>
                                            <p class="mt-1 font-semibold text-slate-900">{{ $serviceRequest->workerProfile?->user->name ?? 'Belum ditentukan' }}</p>
                                        </div>
                                        <div class="panel-soft p-4">
                                            <p class="text-slate-500">Pembayaran</p>
                                            <p class="mt-1 font-semibold capitalize text-slate-900">{{ str_replace('_', ' ', $serviceRequest->payment_method) }} • {{ $serviceRequest->payment_status }}</p>
                                        </div>
                                    </div>
                                    @if ($serviceRequest->userAddress)
                                        <p class="text-sm text-slate-500">Alamat: {{ $serviceRequest->userAddress->label }} • {{ $serviceRequest->userAddress->city }}</p>
                                    @endif
                                </div>

                                <div class="flex w-full flex-col gap-3 lg:items-stretch">
                                    <span class="text-sm font-semibold text-slate-700">
                                        {{ $serviceRequest->budget_estimate ? 'Rp'.number_format($serviceRequest->budget_estimate, 0, ',', '.') : 'Budget fleksibel' }}
                                    </span>
                                    <a href="{{ route('service-requests.show', $serviceRequest) }}" class="button-secondary w-full">Lihat detail</a>
                                    @if (in_array($serviceRequest->status, ['submitted', 'reviewed', 'assigned'], true))
                                        <form action="{{ route('service-requests.update', $serviceRequest) }}" method="POST" class="space-y-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <input type="hidden" name="cancellation_reason" value="Dibatalkan oleh pelanggan.">
                                            <button type="submit" class="button-accent w-full">Batalkan pesanan</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="p-10 text-center text-slate-500">Belum ada request layanan. Mulai dengan membuat request pertamamu.</div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
