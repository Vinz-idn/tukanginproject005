<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-emerald-600">Admin tukang</p>
                <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900">Kelola partner jasa dan status verifikasinya.</h1>
            </div>
            <a href="{{ route('admin.workers.create') }}" class="button-primary">Tambah Tukang</a>
        </div>
    </x-slot>

    <div class="shell-container">
        <x-flash-message />

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($workers as $workerProfile)
                <article class="panel p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-emerald-600">{{ $workerProfile->serviceCategory?->name ?? 'Belum ada kategori' }}</p>
                            <h2 class="mt-2 text-2xl font-bold text-slate-900">{{ $workerProfile->user->name }}</h2>
                        </div>
                        <span class="badge-soft">{{ ucfirst($workerProfile->verification_status) }}</span>
                    </div>
                    <p class="mt-4 text-sm text-slate-500">{{ $workerProfile->user->email }}</p>
                    <p class="mt-2 text-sm leading-7 text-slate-600">{{ $workerProfile->bio ?: 'Belum ada bio.' }}</p>
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        @if($workerProfile->verification_status === 'pending')
                            <form action="{{ route('admin.workers.verify', $workerProfile) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="button-primary bg-emerald-500 hover:bg-emerald-600">✅ Verifikasi</button>
                            </form>
                        @endif
                        <a href="{{ route('admin.workers.edit', $workerProfile) }}" class="button-secondary">Edit</a>
                        <form action="{{ route('admin.workers.destroy', $workerProfile) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="button-secondary border-rose-200 text-rose-700 hover:bg-rose-50 hover:border-rose-300">Hapus</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="panel md:col-span-2 xl:col-span-3 p-10 text-center text-slate-500">Belum ada partner tukang.</div>
            @endforelse
        </div>
    </div>
</x-app-layout>
