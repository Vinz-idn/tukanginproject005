<x-guest-layout>
    <div class="mb-4 text-sm text-slate-600">
        Masukkan email akunmu. Kami akan mengirimkan kode acak ke email tersebut agar reset password tetap aman.
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 block w-full rounded-2xl border-sky-200" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4 flex items-center justify-between gap-4">
            <a href="{{ route('password.reset') }}" class="text-sm font-semibold text-sky-600">Sudah punya kode?</a>
            <x-primary-button class="rounded-full bg-sky-500 px-5 py-3 text-white hover:bg-sky-600 focus:bg-sky-600">
                Kirim kode reset
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
