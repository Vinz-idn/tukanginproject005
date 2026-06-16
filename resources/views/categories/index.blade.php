<x-layouts.marketing>
    <section class="shell-container py-14">
        <div class="max-w-2xl">
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-emerald-600">Kategori layanan</p>
            <h1 class="mt-3 text-4xl font-black tracking-tight text-slate-900">Pilih jenis layanan yang paling relevan dengan kebutuhanmu.</h1>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($categories as $category)
                <article class="panel p-6">
                    <h2 class="text-2xl font-bold text-slate-900">{{ $category->name }}</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $category->description }}</p>
                    <div class="mt-6 flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-500">{{ $category->worker_profiles_count }} tukang</span>
                        <a href="{{ route('workers.index', ['category' => $category->id]) }}" class="button-secondary">Lihat Tukang</a>
                    </div>
                </article>
            @empty
                <div class="panel md:col-span-2 xl:col-span-3 p-10 text-center text-slate-500">Belum ada kategori yang aktif.</div>
            @endforelse
        </div>
    </section>
</x-layouts.marketing>
