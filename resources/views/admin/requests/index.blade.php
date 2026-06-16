<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-emerald-600">Admin request</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900">Tinjau, tugaskan, dan ubah status semua permintaan layanan.</h1>
        </div>
    </x-slot>

    <div class="shell-container">
        <x-flash-message />

        <form action="{{ route('admin.requests.index') }}" method="GET" class="panel mb-6 flex flex-col gap-4 p-5 sm:flex-row">
            <select name="status" class="field-input">
                <option value="">Semua status</option>
                @foreach ($requestStatuses as $status)
                    <option value="{{ $status }}" @selected($selectedStatus === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="button-primary sm:w-auto">Filter</button>
        </form>

        <div class="space-y-6">
            @forelse ($requests as $serviceRequest)
                <article class="panel p-6">
                    <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">
                        <div class="max-w-2xl">
                            <div class="flex flex-wrap items-center gap-3">
                                <h2 class="text-xl font-bold text-slate-900">{{ $serviceRequest->title }}</h2>
                                <span class="status-pill status-{{ $serviceRequest->status }}">{{ ucfirst($serviceRequest->status) }}</span>
                            </div>
                            <p class="mt-2 text-sm text-slate-500">{{ $serviceRequest->customer->name }} • {{ $serviceRequest->serviceCategory->name }} • {{ $serviceRequest->location }}</p>
                            <p class="mt-3 text-sm leading-7 text-slate-600">{{ $serviceRequest->description }}</p>
                        </div>

                        <form action="{{ route('admin.requests.update', $serviceRequest) }}" method="POST" class="w-full max-w-sm space-y-4">
                            @csrf
                            @method('PUT')
                            <div>
                                <label class="field-label">Tugaskan ke tukang</label>
                                <select name="worker_profile_id" class="field-input">
                                    <option value="">Belum ditugaskan</option>
                                    @foreach ($workerOptions as $workerOption)
                                        <option value="{{ $workerOption->id }}" @selected($serviceRequest->worker_profile_id === $workerOption->id)>{{ $workerOption->user->name }} — {{ $workerOption->service_area }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="field-label">Status</label>
                                <select name="status" class="field-input">
                                    @foreach ($requestStatuses as $status)
                                        <option value="{{ $status }}" @selected($serviceRequest->status === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="button-primary w-full">Simpan perubahan</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="panel p-10 text-center text-slate-500">Belum ada request layanan.</div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $requests->links() }}
        </div>
    </div>
</x-app-layout>
