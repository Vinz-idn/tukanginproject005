<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="section-kicker">Request layanan</p>
            <h1 class="page-title mt-3">Pesan kebutuhan rumah dengan brief, alamat, dan pembayaran yang lebih mudah dipindai.</h1>
        </div>
    </x-slot>

    <div class="shell-container">
        <div class="mx-auto max-w-6xl">
            <x-flash-message />

            <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">
                <form action="{{ route('service-requests.store') }}" method="POST" class="panel p-8" x-data="{
                    selectedAddress: '',
                    addresses: {{ Js::from($addresses->mapWithKeys(fn ($address) => [$address->id => [
                        'full_address' => $address->full_address,
                        'city' => $address->city,
                    ]])) }},
                }">
                    @csrf

                    @if ($selectedWorker)
                        <div class="mb-6 rounded-[1.75rem] border border-teal-200 bg-teal-50 p-5">
                            <p class="text-sm font-semibold text-teal-800">Request akan diarahkan ke</p>
                            <p class="mt-2 font-['Outfit'] text-2xl font-black text-slate-950">{{ $selectedWorker->user->name }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ $selectedWorker->serviceCategory?->name }} • {{ $selectedWorker->service_area }}</p>
                        </div>
                        <input type="hidden" name="worker_profile_id" value="{{ $selectedWorker->id }}">
                    @endif

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label for="service_category_id" class="field-label">Kategori jasa</label>
                            <select id="service_category_id" name="service_category_id" class="field-input">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('service_category_id', $selectedWorker?->service_category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('service_category_id')" class="mt-2" />
                        </div>

                        <div>
                            <label for="payment_method" class="field-label">Metode pembayaran</label>
                            <select id="payment_method" name="payment_method" class="field-input">
                                @foreach ($paymentMethods as $paymentMethod)
                                    <option value="{{ $paymentMethod }}" @selected(old('payment_method', 'cash') === $paymentMethod)>{{ ucwords(str_replace('_', ' ', $paymentMethod)) }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
                        </div>

                        <div>
                            <label for="user_address_id" class="field-label">Pilih alamat tersimpan</label>
                            <select
                                id="user_address_id"
                                name="user_address_id"
                                class="field-input"
                                x-model="selectedAddress"
                                x-on:change="
                                    if (!addresses[selectedAddress]) { return; }
                                    const locationInput = document.getElementById('location');
                                    locationInput.value = `${addresses[selectedAddress].full_address}, ${addresses[selectedAddress].city}`;
                                "
                            >
                                <option value="">Pakai lokasi manual</option>
                                @foreach ($addresses as $address)
                                    <option value="{{ $address->id }}" @selected((string) old('user_address_id') === (string) $address->id)>{{ $address->label }} • {{ $address->city }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('user_address_id')" class="mt-2" />
                        </div>

                        <div>
                            <label for="location" class="field-label">Lokasi pekerjaan</label>
                            <input id="location" type="text" name="location" value="{{ old('location') }}" class="field-input" placeholder="Contoh: Ruko Blok A2, Karawang Barat">
                            <x-input-error :messages="$errors->get('location')" class="mt-2" />
                        </div>

                        <div class="md:col-span-2">
                            <label for="title" class="field-label">Judul kebutuhan</label>
                            <input id="title" type="text" name="title" value="{{ old('title') }}" class="field-input" placeholder="Contoh: Service AC 2 unit + cek saluran air">
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div class="md:col-span-2">
                            <label for="description" class="field-label">Deskripsi detail</label>
                            <textarea id="description" name="description" class="field-textarea" placeholder="Ceritakan semua kebutuhan yang ingin dikerjakan, prioritas pekerjaan, dan catatan lokasi.">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div>
                            <label for="service_date" class="field-label">Tanggal kebutuhan</label>
                            <input id="service_date" type="date" name="service_date" value="{{ old('service_date') }}" class="field-input">
                            <x-input-error :messages="$errors->get('service_date')" class="mt-2" />
                        </div>

                        <div>
                            <label for="budget_estimate" class="field-label">Estimasi budget</label>
                            <input id="budget_estimate" type="number" min="0" name="budget_estimate" value="{{ old('budget_estimate') }}" class="field-input" placeholder="Contoh: 350000">
                            <x-input-error :messages="$errors->get('budget_estimate')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <a href="{{ route('dashboard.customer') }}" class="button-secondary">Kembali</a>
                        <button type="submit" class="button-primary">Kirim request</button>
                    </div>
                </form>

                <aside class="space-y-6">
                    <div class="panel-contrast p-6">
                        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-teal-200">Booking guide</p>
                        <h2 class="mt-3 font-['Outfit'] text-3xl font-black">Isi brief yang jelas</h2>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Semua field existing tetap dipertahankan. Tampilan baru hanya membantu customer mengisi data lebih cepat dan lebih percaya diri.</p>
                    </div>

                    <div class="panel p-6">
                        <h3 class="font-['Outfit'] text-xl font-black text-slate-900">Checklist sebelum kirim</h3>
                        <div class="mt-4 space-y-3 text-sm leading-7 text-slate-600">
                            <p>• Pilih kategori layanan yang paling mendekati kebutuhan.</p>
                            <p>• Pastikan lokasi sudah spesifik agar tukang mudah memperkirakan pekerjaan.</p>
                            <p>• Isi budget bila ingin membantu penyaringan penawaran lebih cepat.</p>
                            <p>• Jika memilih tukang tertentu, request tetap diarahkan ke profil tersebut.</p>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
