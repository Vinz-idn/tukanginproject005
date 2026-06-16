<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-emerald-600">Edit tukang</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $workerProfile->user->name }}</h1>
        </div>
    </x-slot>

    <div class="shell-container">
        <div class="mx-auto max-w-4xl">
            <x-flash-message />

            <form action="{{ route('admin.workers.update', $workerProfile) }}" method="POST" class="panel p-8">
                @csrf
                @method('PUT')

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="field-label" for="name">Nama</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $workerProfile->user->name) }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label" for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $workerProfile->user->email) }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label" for="service_category_id">Kategori</label>
                        <select id="service_category_id" name="service_category_id" class="field-input">
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('service_category_id', $workerProfile->service_category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="field-label" for="service_area">Area layanan</label>
                        <input id="service_area" type="text" name="service_area" value="{{ old('service_area', $workerProfile->service_area) }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label" for="years_experience">Pengalaman</label>
                        <input id="years_experience" type="number" min="0" name="years_experience" value="{{ old('years_experience', $workerProfile->years_experience) }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label" for="starting_price">Tarif mulai</label>
                        <input id="starting_price" type="number" min="0" name="starting_price" value="{{ old('starting_price', $workerProfile->starting_price) }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label" for="verification_status">Status verifikasi</label>
                        <select id="verification_status" name="verification_status" class="field-input">
                            @foreach (['pending', 'verified', 'suspended'] as $status)
                                <option value="{{ $status }}" @selected(old('verification_status', $workerProfile->verification_status) === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-center gap-3 pt-8">
                        <input id="is_featured" type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $workerProfile->is_featured)) class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <label for="is_featured" class="text-sm font-medium text-slate-700">Tampilkan sebagai featured</label>
                    </div>
                    <div class="md:col-span-2">
                        <label class="field-label" for="bio">Bio</label>
                        <textarea id="bio" name="bio" class="field-textarea">{{ old('bio', $workerProfile->bio) }}</textarea>
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <a href="{{ route('admin.workers.index') }}" class="button-secondary">Batal</a>
                    <button type="submit" class="button-primary">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
