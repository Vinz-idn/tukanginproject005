<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-sky-600">Akun saya</p>
            <h2 class="mt-2 font-['Outfit'] text-3xl font-bold tracking-tight text-slate-900">Kelola akun, foto profil, dan alamat tersimpan.</h2>
        </div>
    </x-slot>

    <div class="shell-container">
        <x-flash-message />

        <div class="grid gap-6 xl:grid-cols-[0.88fr_1.12fr]">
            <section class="space-y-6">
                @php
                    $profilePhotoPath = $user->photo_path ?? $user->workerProfile?->photo_path;
                    $photoExists = $profilePhotoPath && \Storage::disk('public')->exists($profilePhotoPath);
                @endphp
                <div class="panel p-6" x-data="{ preview: '{{ $photoExists ? asset('storage/'.$profilePhotoPath) : '' }}' }">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-start">
                        <div class="flex h-32 w-32 shrink-0 items-center justify-center overflow-hidden rounded-[2rem] bg-sky-100">
                            <template x-if="preview">
                                <img :src="preview" alt="Foto akun" class="h-full w-full object-cover">
                            </template>
                            <template x-if="!preview">
                                <span class="font-['Outfit'] text-4xl font-bold text-sky-700">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            </template>
                        </div>

                        <div class="flex-1">
                            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-sky-600">Foto akun</p>
                            <h3 class="mt-2 font-['Outfit'] text-2xl font-bold text-slate-900">{{ $user->name }}</h3>
                            <p class="mt-2 text-sm text-slate-500">{{ $user->email }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $user->phone_number ?: 'Nomor telepon belum diisi' }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('profile.photo.update') }}" enctype="multipart/form-data" class="mt-5 flex max-w-sm flex-col items-start gap-4">
                        @csrf
                        @method('PATCH')
                        <input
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
                        <x-input-error :messages="$errors->get('photo')" />
                        <button type="submit" class="button-primary">Upload foto</button>
                    </form>

                    @if ($user->photo_path)
                        <form method="POST" action="{{ route('profile.photo.destroy') }}" class="mt-3">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="button-secondary">Hapus foto</button>
                        </form>
                    @endif
                </div>

                <div class="panel p-6">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="panel p-6">
                    @include('profile.partials.update-password-form')
                </div>

                <div class="panel p-6">
                    @include('profile.partials.delete-user-form')
                </div>
            </section>

            <section class="space-y-6" x-data="{ createOpen: false }">
                <div class="panel p-6">
                    <div class="flex items-start justify-between gap-4 sm:items-center">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-sky-600">Alamat pelanggan</p>
                            <h3 class="mt-2 font-['Outfit'] text-2xl font-bold text-slate-900">Simpan banyak alamat untuk checkout layanan berbeda</h3>
                        </div>
                        <button type="button" class="button-primary shrink-0 whitespace-nowrap" @click="createOpen = !createOpen">Tambah alamat</button>
                    </div>

                    <form x-show="createOpen" x-transition method="POST" action="{{ route('profile.addresses.store') }}" class="mt-6 grid gap-4 md:grid-cols-2">
                        @csrf
                        <div>
                            <label class="field-label">Label</label>
                            <input type="text" name="label" value="{{ old('label') }}" class="field-input" placeholder="Home / Office">
                        </div>
                        <div>
                            <label class="field-label">Nama penerima</label>
                            <input type="text" name="recipient_name" value="{{ old('recipient_name') }}" class="field-input">
                        </div>
                        <div>
                            <label class="field-label">Nomor telepon</label>
                            <input type="text" name="phone_number" value="{{ old('phone_number') }}" class="field-input">
                        </div>
                        <div>
                            <label class="field-label">Kota</label>
                            <input type="text" name="city" value="{{ old('city') }}" class="field-input">
                        </div>
                        <div class="md:col-span-2">
                            <label class="field-label">Alamat lengkap</label>
                            <textarea name="full_address" class="field-textarea">{{ old('full_address') }}</textarea>
                        </div>
                        <div>
                            <label class="field-label">Kode pos</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="field-input">
                        </div>
                        <div>
                            <label class="field-label">Catatan</label>
                            <input type="text" name="notes" value="{{ old('notes') }}" class="field-input">
                        </div>
                        <label class="md:col-span-2 inline-flex items-center gap-3 text-sm text-slate-600">
                            <input type="checkbox" name="is_primary" value="1" class="rounded border-sky-300 text-sky-600 focus:ring-sky-500">
                            Jadikan alamat utama
                        </label>
                        <div class="md:col-span-2 flex justify-end">
                            <button type="submit" class="button-primary">Simpan alamat</button>
                        </div>
                    </form>
                </div>

                <div class="grid gap-4">
                    @forelse ($addresses as $address)
                        <article class="panel p-6" x-data="{ open: false }">
                            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                <div>
                                    <div class="flex items-center gap-3">
                                        <h4 class="font-['Outfit'] text-xl font-bold text-slate-900">{{ $address->label }}</h4>
                                        @if ($address->is_primary)
                                            <span class="badge-pastel">Primary</span>
                                        @endif
                                    </div>
                                    <p class="mt-2 text-sm text-slate-500">{{ $address->recipient_name }} • {{ $address->phone_number }}</p>
                                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $address->full_address }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $address->city }} • {{ $address->postal_code }}</p>
                                    @if ($address->notes)
                                        <p class="mt-2 text-sm text-slate-500">Catatan: {{ $address->notes }}</p>
                                    @endif
                                </div>
                                <div class="flex flex-wrap gap-3">
                                    <button type="button" class="button-secondary" @click="open = !open">Edit</button>
                                    <form method="POST" action="{{ route('profile.addresses.destroy', $address) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button-accent">Hapus</button>
                                    </form>
                                </div>
                            </div>

                            <form x-show="open" x-transition method="POST" action="{{ route('profile.addresses.update', $address) }}" class="mt-6 grid gap-4 border-t border-sky-100 pt-6 md:grid-cols-2">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label class="field-label">Label</label>
                                    <input type="text" name="label" value="{{ $address->label }}" class="field-input">
                                </div>
                                <div>
                                    <label class="field-label">Nama penerima</label>
                                    <input type="text" name="recipient_name" value="{{ $address->recipient_name }}" class="field-input">
                                </div>
                                <div>
                                    <label class="field-label">Nomor telepon</label>
                                    <input type="text" name="phone_number" value="{{ $address->phone_number }}" class="field-input">
                                </div>
                                <div>
                                    <label class="field-label">Kota</label>
                                    <input type="text" name="city" value="{{ $address->city }}" class="field-input">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="field-label">Alamat lengkap</label>
                                    <textarea name="full_address" class="field-textarea">{{ $address->full_address }}</textarea>
                                </div>
                                <div>
                                    <label class="field-label">Kode pos</label>
                                    <input type="text" name="postal_code" value="{{ $address->postal_code }}" class="field-input">
                                </div>
                                <div>
                                    <label class="field-label">Catatan</label>
                                    <input type="text" name="notes" value="{{ $address->notes }}" class="field-input">
                                </div>
                                <label class="md:col-span-2 inline-flex items-center gap-3 text-sm text-slate-600">
                                    <input type="checkbox" name="is_primary" value="1" class="rounded border-sky-300 text-sky-600 focus:ring-sky-500" @checked($address->is_primary)>
                                    Jadikan alamat utama
                                </label>
                                <div class="md:col-span-2 flex justify-end">
                                    <button type="submit" class="button-primary">Update alamat</button>
                                </div>
                            </form>
                        </article>
                    @empty
                        <div class="panel p-6 text-sm text-slate-500">Belum ada alamat tersimpan.</div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
