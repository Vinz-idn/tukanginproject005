<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="section-kicker">Request terbuka</p>
                <h1 class="page-title mt-3">Cari dan ambil request yang belum punya tukang.</h1>
            </div>
            <a href="{{ route('dashboard.worker') }}" class="button-secondary whitespace-nowrap">Kembali ke dashboard</a>
        </div>
    </x-slot>

    <div class="shell-container">
        <x-flash-message />

        <section class="table-shell">
            <div class="table-toolbar">
                <form action="{{ route('dashboard.worker.open-requests') }}" method="GET" class="grid gap-3 lg:grid-cols-[1fr_240px_auto]">
                    <input type="text" name="open_request_search" value="{{ $openRequestFilters['search'] }}" placeholder="Cari judul, lokasi, kategori, pelanggan" class="field-input">
                    <select name="open_request_category" class="field-input">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) $openRequestFilters['category'] === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="button-primary whitespace-nowrap">Cari request</button>
                </form>
            </div>

            <div class="px-5 sm:px-6">
                @forelse ($openRequests as $serviceRequest)
                    <article class="border-t border-stone-200 py-5 first:border-t-0">
                        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_18rem] xl:items-start xl:gap-8">
                            <div class="space-y-3">
                                <div class="flex flex-wrap items-center gap-3">
                                    <h2 class="font-['Outfit'] text-xl font-black text-slate-900">{{ $serviceRequest->title }}</h2>
                                    <span class="badge-soft">{{ $serviceRequest->serviceCategory->name }}</span>
                                    <span class="status-pill status-{{ $serviceRequest->status }}">{{ ucfirst($serviceRequest->status) }}</span>
                                </div>
                                <p class="text-sm text-slate-500">
                                    {{ $serviceRequest->location }} • Pelanggan {{ $serviceRequest->customer->name }} • Rating {{ number_format((float) $serviceRequest->customer->customer_rating, 1) }}/5
                                </p>
                                <p class="max-w-3xl text-sm leading-7 text-slate-600">{{ $serviceRequest->description }}</p>
                                <div class="flex flex-wrap gap-3 text-sm">
                                    <span class="panel-soft px-4 py-3">
                                        Budget {{ $serviceRequest->budget_estimate ? 'Rp'.number_format($serviceRequest->budget_estimate, 0, ',', '.') : 'fleksibel' }}
                                    </span>
                                    <span class="panel-soft px-4 py-3">
                                        {{ optional($serviceRequest->service_date)->format('d M Y') ?: 'Jadwal fleksibel' }}
                                    </span>
                                    <span class="panel-soft px-4 py-3 capitalize">
                                        {{ str_replace('_', ' ', $serviceRequest->payment_method) }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex w-full flex-col gap-3">
                                <a href="{{ route('service-requests.show', $serviceRequest) }}" class="button-secondary w-full">Lihat detail</a>
                                @if ($canClaimOpenRequests)
                                    <form action="{{ route('worker-requests.claim', $serviceRequest) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="button-primary w-full">Ambil request</button>
                                    </form>
                                @else
                                    <div class="rounded-[1.35rem] border border-amber-200 bg-amber-50 px-4 py-3 text-center text-sm font-semibold text-amber-800">
                                        Menunggu verifikasi admin
                                    </div>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="p-10 text-center text-slate-500">Belum ada request terbuka yang cocok.</div>
                @endforelse
            </div>
        </section>
    </div>
</x-app-layout>
