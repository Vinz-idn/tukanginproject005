<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-sky-600">Profil jasa</p>
            <h1 class="mt-2 font-['Outfit'] text-3xl font-bold tracking-tight text-slate-900">Lengkapi layanan, upload foto kerja, dan tampilkan hasil terbaikmu.</h1>
        </div>
    </x-slot>

    <div class="shell-container">
        <div class="mx-auto max-w-6xl space-y-6">
            <x-flash-message />

            <div class="grid gap-6 xl:grid-cols-[0.9fr_1.1fr]">
                <section class="space-y-6">
                    @php
                        $workerPhotoExists = $workerProfile->photo_path && \Storage::disk('public')->exists($workerProfile->photo_path);
                    @endphp
                    <form action="{{ route('worker-profile.update') }}" method="POST" enctype="multipart/form-data" class="panel p-8" x-data="{ preview: '{{ $workerPhotoExists ? asset('storage/'.$workerProfile->photo_path) : '' }}' }">
                        @csrf
                        @method('PATCH')

                        <div class="mb-6 flex flex-col gap-6 lg:flex-row lg:items-start">
                            <div class="flex h-36 w-36 shrink-0 items-center justify-center overflow-hidden rounded-[2rem] bg-sky-100">
                                <template x-if="preview">
                                    <img :src="preview" alt="Foto tukang" class="h-full w-full object-cover">
                                </template>
                                <template x-if="!preview">
                                    <span class="font-['Outfit'] text-5xl font-bold text-sky-700">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                                </template>
                            </div>

                            <div class="flex-1">
                                <label class="field-label" for="photo">Foto profil jasa</label>
                                <input
                                    id="photo"
                                    type="file"
                                    name="photo"
                                    accept=".jpg,.jpeg,.png"
                                    class="field-input"
                                    x-on:change="
                                        const file = $event.target.files[0];
                                        if (!file) { return; }
                                        const reader = new FileReader();
                                        reader.onload = (event) => preview = event.target.result;
                                        reader.readAsDataURL(file);
                                    "
                                >
                                <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                            </div>
                        </div>

                        <div class="grid gap-6 md:grid-cols-2">
                            <div>
                                <label class="field-label" for="service_category_id">Kategori utama</label>
                                <select id="service_category_id" name="service_category_id" class="field-input">
                                    <option value="">Pilih kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected(old('service_category_id', $workerProfile->service_category_id) == $category->id)>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('service_category_id')" class="mt-2" />
                            </div>

                            <div>
                                <label class="field-label" for="service_area">Area layanan</label>
                                <input id="service_area" type="text" name="service_area" value="{{ old('service_area', $workerProfile->service_area) }}" class="field-input">
                                <x-input-error :messages="$errors->get('service_area')" class="mt-2" />
                            </div>

                            <div>
                                <label class="field-label" for="years_experience">Pengalaman (tahun)</label>
                                <input id="years_experience" type="number" min="0" name="years_experience" value="{{ old('years_experience', $workerProfile->years_experience) }}" class="field-input">
                                <x-input-error :messages="$errors->get('years_experience')" class="mt-2" />
                            </div>

                            <div>
                                <label class="field-label" for="starting_price">Tarif mulai</label>
                                <input id="starting_price" type="number" min="0" name="starting_price" value="{{ old('starting_price', $workerProfile->starting_price) }}" class="field-input">
                                <x-input-error :messages="$errors->get('starting_price')" class="mt-2" />
                            </div>

                            <div>
                                <label class="field-label" for="max_active_orders">Kapasitas order aktif</label>
                                <input id="max_active_orders" type="number" min="1" name="max_active_orders" value="{{ old('max_active_orders', $workerProfile->max_active_orders) }}" class="field-input">
                                <x-input-error :messages="$errors->get('max_active_orders')" class="mt-2" />
                            </div>

                            <div class="md:col-span-2">
                                <label class="field-label" for="bio">Bio layanan</label>
                                <textarea id="bio" name="bio" class="field-textarea">{{ old('bio', $workerProfile->bio) }}</textarea>
                                <x-input-error :messages="$errors->get('bio')" class="mt-2" />
                            </div>
                        </div>

                        <div class="mt-8 flex justify-end gap-3">
                            <a href="{{ route('dashboard.worker') }}" class="button-secondary">Kembali</a>
                            <button type="submit" class="button-primary">Simpan profil jasa</button>
                        </div>
                    </form>
                </section>

                <section class="space-y-6">
                    <div class="panel p-6" x-data="{ imagePreview: '' }">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-sky-600">Galeri kerja</p>
                                <h2 class="mt-2 font-['Outfit'] text-2xl font-bold text-slate-900">Upload hasil pekerjaan sungguhan</h2>
                            </div>
                            <span class="badge-soft">{{ $workerProfile->galleries->count() }} foto</span>
                        </div>

                        <form action="{{ route('worker-gallery.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 grid gap-4">
                            @csrf
                            <div>
                                <label class="field-label" for="gallery-image">Foto hasil kerja</label>
                                <input
                                    id="gallery-image"
                                    type="file"
                                    name="image"
                                    accept=".jpg,.jpeg,.png"
                                    class="field-input"
                                    x-on:change="
                                        const file = $event.target.files[0];
                                        if (!file) { return; }
                                        const reader = new FileReader();
                                        reader.onload = (event) => imagePreview = event.target.result;
                                        reader.readAsDataURL(file);
                                    "
                                >
                            </div>
                            <template x-if="imagePreview">
                                <img :src="imagePreview" alt="Preview gallery" class="h-56 w-full rounded-[1.75rem] object-cover">
                            </template>
                            <div>
                                <label class="field-label">Judul</label>
                                <input type="text" name="title" class="field-input" placeholder="Contoh: Renovasi kamar mandi">
                            </div>
                            <div>
                                <label class="field-label">Deskripsi</label>
                                <textarea name="description" class="field-textarea" placeholder="Jelaskan singkat pekerjaan pada foto ini."></textarea>
                            </div>
                            <button type="submit" class="button-primary">Tambah ke galeri</button>
                        </form>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        @forelse ($workerProfile->galleries as $gallery)
                            <article class="panel overflow-hidden p-4" x-data="{ open: false }">
                                @if ($gallery->image_path && \Storage::disk('public')->exists($gallery->image_path))
                                    <img src="{{ asset('storage/'.$gallery->image_path) }}" alt="{{ $gallery->title ?: 'Worker gallery' }}" class="h-44 w-full rounded-[1.5rem] object-cover">
                                @else
                                    <div class="flex h-44 w-full items-center justify-center rounded-[1.5rem] bg-stone-100">
                                        <span class="font-['Outfit'] text-sm font-semibold text-slate-400">Gambar tidak ditemukan</span>
                                    </div>
                                @endif
                                <div class="mt-4">
                                    <h3 class="font-semibold text-slate-900">{{ $gallery->title ?: 'Tanpa judul' }}</h3>
                                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $gallery->description ?: 'Belum ada deskripsi.' }}</p>
                                </div>
                                <div class="mt-4 flex gap-3">
                                    <button type="button" class="button-secondary flex-1" @click="open = !open">Edit</button>
                                    <form method="POST" action="{{ route('worker-gallery.destroy', $gallery) }}" class="flex-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button-accent w-full">Hapus</button>
                                    </form>
                                </div>

                                <form x-show="open" x-transition action="{{ route('worker-gallery.update', $gallery) }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3 border-t border-sky-100 pt-4">
                                    @csrf
                                    @method('PATCH')
                                    <input type="file" name="image" accept=".jpg,.jpeg,.png" class="field-input">
                                    <input type="text" name="title" value="{{ $gallery->title }}" class="field-input">
                                    <textarea name="description" class="field-textarea">{{ $gallery->description }}</textarea>
                                    <button type="submit" class="button-primary w-full">Simpan perubahan</button>
                                </form>
                            </article>
                        @empty
                            <div class="panel p-6 text-sm text-slate-500 md:col-span-2">Belum ada galeri kerja yang diupload.</div>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
