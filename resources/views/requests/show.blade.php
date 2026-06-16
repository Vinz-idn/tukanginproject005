<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="section-kicker">Detail request</p>
                <h1 class="page-title mt-3">{{ $serviceRequest->title }}</h1>
            </div>
            <a href="{{ route('dashboard') }}" class="button-secondary">Kembali ke dashboard</a>
        </div>
    </x-slot>

    <div class="shell-container">
        <div class="mx-auto max-w-7xl">
            <x-flash-message />

            <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">
                <div class="space-y-6">
                    <div class="panel p-8">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="badge-soft">{{ $serviceRequest->serviceCategory->name }}</span>
                            <span class="status-pill status-{{ $serviceRequest->status }}">{{ ucfirst($serviceRequest->status) }}</span>
                        </div>

                        <dl class="mt-8 grid gap-6 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm text-slate-500">Lokasi</dt>
                                <dd class="mt-2 font-semibold text-slate-900">{{ $serviceRequest->location }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-slate-500">Tanggal kebutuhan</dt>
                                <dd class="mt-2 font-semibold text-slate-900">{{ optional($serviceRequest->service_date)->format('d M Y') ?: 'Fleksibel' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-slate-500">Estimasi budget</dt>
                                <dd class="mt-2 font-semibold text-slate-900">{{ $serviceRequest->budget_estimate ? 'Rp'.number_format($serviceRequest->budget_estimate, 0, ',', '.') : 'Belum diisi' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-slate-500">Pembayaran</dt>
                                <dd class="mt-2 font-semibold capitalize text-slate-900">{{ str_replace('_', ' ', $serviceRequest->payment_method) }} • {{ $serviceRequest->payment_status }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-slate-500">Pelanggan</dt>
                                <dd class="mt-2 font-semibold text-slate-900">{{ $serviceRequest->customer->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-slate-500">Alamat tersimpan</dt>
                                <dd class="mt-2 font-semibold text-slate-900">{{ $serviceRequest->userAddress?->label ?? 'Tidak memakai alamat tersimpan' }}</dd>
                            </div>
                        </dl>

                        <div class="mt-8">
                            <h2 class="font-['Outfit'] text-xl font-black text-slate-900">Deskripsi kebutuhan</h2>
                            <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $serviceRequest->description }}</p>
                        </div>

                        @if ($serviceRequest->cancellation_reason)
                            <div class="mt-8 rounded-[1.5rem] border border-rose-200 bg-rose-50 p-5">
                                <p class="text-sm font-semibold text-rose-700">Alasan pembatalan / penolakan</p>
                                <p class="mt-2 text-sm leading-6 text-rose-700">{{ $serviceRequest->cancellation_reason }}</p>
                            </div>
                        @endif
                    </div>

                    @if ($serviceRequest->status === 'completed')
                        <div class="grid gap-6 md:grid-cols-2">
                            @if (auth()->user()->isCustomer())
                                <div class="panel p-6">
                                    <h2 class="font-['Outfit'] text-xl font-black text-slate-900">Nilai performa tukang</h2>
                                    <p class="mt-2 text-sm text-slate-500">Berikan rating detail agar reputasi tukang tampil lebih akurat.</p>
                                    <form action="{{ route('service-reviews.store', $serviceRequest) }}" method="POST" class="mt-5 space-y-4">
                                        @csrf
                                        <input type="hidden" name="direction" value="customer_to_worker">
                                        <div class="grid gap-4 sm:grid-cols-2">
                                            <div>
                                                <label class="field-label">Rating utama</label>
                                                <input type="number" min="1" max="5" name="rating" value="{{ old('rating', $existingCustomerReview?->rating) }}" class="field-input">
                                            </div>
                                            <div>
                                                <label class="field-label">Kualitas kerja</label>
                                                <input type="number" min="1" max="5" name="quality_rating" value="{{ old('quality_rating', $existingCustomerReview?->quality_rating) }}" class="field-input">
                                            </div>
                                            <div>
                                                <label class="field-label">Komunikasi</label>
                                                <input type="number" min="1" max="5" name="communication_rating" value="{{ old('communication_rating', $existingCustomerReview?->communication_rating) }}" class="field-input">
                                            </div>
                                            <div>
                                                <label class="field-label">Ketepatan waktu</label>
                                                <input type="number" min="1" max="5" name="timeliness_rating" value="{{ old('timeliness_rating', $existingCustomerReview?->timeliness_rating) }}" class="field-input">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="field-label">Komentar</label>
                                            <textarea name="comment" class="field-textarea">{{ old('comment', $existingCustomerReview?->comment) }}</textarea>
                                        </div>
                                        <button type="submit" class="button-primary w-full">Simpan review tukang</button>
                                    </form>
                                </div>
                            @endif

                            @if (auth()->user()->isWorker() && $serviceRequest->workerProfile?->user_id === auth()->id())
                                <div class="panel p-6">
                                    <h2 class="font-['Outfit'] text-xl font-black text-slate-900">Nilai pelanggan</h2>
                                    <p class="mt-2 text-sm text-slate-500">Rating ini membantumu menyaring customer di order berikutnya.</p>
                                    <form action="{{ route('service-reviews.store', $serviceRequest) }}" method="POST" class="mt-5 space-y-4">
                                        @csrf
                                        <input type="hidden" name="direction" value="worker_to_customer">
                                        <div class="grid gap-4 sm:grid-cols-2">
                                            <div>
                                                <label class="field-label">Rating utama</label>
                                                <input type="number" min="1" max="5" name="rating" value="{{ old('rating', $existingWorkerReview?->rating) }}" class="field-input">
                                            </div>
                                            <div>
                                                <label class="field-label">Sikap pelanggan</label>
                                                <input type="number" min="1" max="5" name="attitude_rating" value="{{ old('attitude_rating', $existingWorkerReview?->attitude_rating) }}" class="field-input">
                                            </div>
                                            <div>
                                                <label class="field-label">Komunikasi</label>
                                                <input type="number" min="1" max="5" name="communication_rating" value="{{ old('communication_rating', $existingWorkerReview?->communication_rating) }}" class="field-input">
                                            </div>
                                            <div>
                                                <label class="field-label">Ketepatan jadwal</label>
                                                <input type="number" min="1" max="5" name="timeliness_rating" value="{{ old('timeliness_rating', $existingWorkerReview?->timeliness_rating) }}" class="field-input">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="field-label">Komentar</label>
                                            <textarea name="comment" class="field-textarea">{{ old('comment', $existingWorkerReview?->comment) }}</textarea>
                                        </div>
                                        <button type="submit" class="button-primary w-full">Simpan review pelanggan</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="space-y-6 xl:sticky xl:top-28 xl:self-start">
                    <div class="panel p-6">
                        <h2 class="font-['Outfit'] text-xl font-black text-slate-900">Tukang yang dituju</h2>
                        @if ($serviceRequest->workerProfile)
                            <p class="mt-3 font-semibold text-slate-900">{{ $serviceRequest->workerProfile->user->name }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ $serviceRequest->workerProfile->service_area }}</p>
                            <p class="mt-1 text-sm text-slate-500">Rating {{ number_format((float) $serviceRequest->workerProfile->rating, 1) }}/5</p>
                        @else
                            <p class="mt-3 text-sm text-slate-600">Belum ditugaskan ke tukang tertentu.</p>
                        @endif
                    </div>

                    @if (auth()->user()->isCustomer() && auth()->id() === $serviceRequest->customer_id && $serviceRequest->payment_status !== 'paid')
                        <div class="panel-contrast p-6">
                            <h2 class="font-['Outfit'] text-xl font-black text-white">Pembayaran Midtrans</h2>
                            <p class="mt-2 text-sm text-slate-300">Bayar pesanan ini lewat Midtrans Snap. Status pembayaran akan diperbarui otomatis setelah transaksi.</p>
                            <button
                                type="button"
                                id="pay-now-button"
                                class="button-accent mt-4 w-full"
                                data-payment-url="{{ route('payments.create', $serviceRequest) }}"
                            >
                                Pay Now
                            </button>
                        </div>
                    @endif

                    @if ($serviceRequest->workerProfile?->serviceOfferings?->isNotEmpty())
                        <div class="panel p-6">
                            <h2 class="font-['Outfit'] text-xl font-black text-slate-900">Layanan pada profil tukang</h2>
                            <div class="mt-4 space-y-3">
                                @foreach ($serviceRequest->workerProfile->serviceOfferings as $offering)
                                    <div class="panel-soft p-4">
                                        <div class="flex items-center justify-between gap-3">
                                            <p class="font-semibold text-slate-900">{{ $offering->title }}</p>
                                            <span class="text-sm text-slate-500">Rp{{ number_format($offering->base_price, 0, ',', '.') }}</span>
                                        </div>
                                        <p class="mt-1 text-sm text-slate-500">{{ $offering->serviceCategory->name }} • {{ $offering->estimated_duration ?: 'Durasi fleksibel' }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if (auth()->user()->isWorker() && $serviceRequest->workerProfile?->user_id === auth()->id())
                        <div class="panel p-6">
                            <h2 class="font-['Outfit'] text-xl font-black text-slate-900">Ubah status</h2>
                            <form action="{{ route('worker-requests.update', $serviceRequest) }}" method="POST" class="mt-4 space-y-4">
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
                                <textarea name="cancellation_reason" class="field-input min-h-24" placeholder="Alasan jika dibatalkan atau ditolak.">{{ old('cancellation_reason') }}</textarea>
                                <button type="submit" class="button-primary w-full">Simpan status</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if (config('services.midtrans.client_key') && auth()->user()->isCustomer() && auth()->id() === $serviceRequest->customer_id)
        @push('scripts')
            <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
            <script>
                document.getElementById('pay-now-button')?.addEventListener('click', async function () {
                    const response = await fetch(this.dataset.paymentUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        },
                    });

                    const transaction = await response.json();

                    snap.pay(transaction.token, {
                        onSuccess: function () {
                            window.location.reload();
                        },
                        onPending: function () {
                            window.location.reload();
                        },
                        onError: function () {
                            window.location.reload();
                        },
                    });
                });
            </script>
        @endpush
    @endif
</x-app-layout>
