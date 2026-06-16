<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-emerald-600">Edit kategori</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $category->name }}</h1>
        </div>
    </x-slot>

    <div class="shell-container">
        <div class="mx-auto max-w-3xl">
            <x-flash-message />

            <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="panel p-8">
                @csrf
                @method('PUT')

                <div class="space-y-5">
                    <div>
                        <label class="field-label" for="name">Nama kategori</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label" for="description">Deskripsi</label>
                        <textarea id="description" name="description" class="field-textarea">{{ old('description', $category->description) }}</textarea>
                    </div>
                    <label class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active)) class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        Kategori aktif
                    </label>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <a href="{{ route('admin.categories.index') }}" class="button-secondary">Batal</a>
                    <button type="submit" class="button-primary">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
