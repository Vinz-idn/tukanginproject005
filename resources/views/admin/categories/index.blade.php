<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-emerald-600">Admin kategori</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900">Kelola kategori layanan utama.</h1>
        </div>
    </x-slot>

    <div class="shell-container">
        <x-flash-message />

        <div class="grid gap-6 lg:grid-cols-[380px_1fr]">
            <form action="{{ route('admin.categories.store') }}" method="POST" class="panel p-6">
                @csrf
                <h2 class="text-xl font-bold text-slate-900">Tambah kategori</h2>
                <div class="mt-5 space-y-4">
                    <div>
                        <label class="field-label" for="name">Nama kategori</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label" for="description">Deskripsi</label>
                        <textarea id="description" name="description" class="field-textarea">{{ old('description') }}</textarea>
                    </div>
                    <label class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        Kategori aktif
                    </label>
                    <button type="submit" class="button-primary w-full">Simpan kategori</button>
                </div>
            </form>

            <div class="panel overflow-hidden">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h2 class="text-xl font-bold text-slate-900">Daftar kategori</h2>
                </div>
                <div class="divide-y divide-slate-200">
                    @forelse ($categories as $category)
                        <div class="flex flex-col gap-4 px-6 py-5 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">{{ $category->name }}</h3>
                                <p class="mt-2 text-sm text-slate-500">{{ $category->description }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="badge-soft">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                <a href="{{ route('admin.categories.edit', $category) }}" class="button-secondary">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button-secondary">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-12 text-center text-slate-500">Belum ada kategori.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
