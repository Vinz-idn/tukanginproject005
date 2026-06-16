<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <div>
            <h2 class="font-['Outfit'] text-3xl font-bold text-slate-900">Reset password dengan kode</h2>
            <p class="mt-2 text-sm text-slate-600">Masukkan email, kode 6 digit yang kamu terima, lalu atur password baru.</p>
        </div>

        <div class="mt-6">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 block w-full rounded-2xl border-sky-200" type="email" name="email" :value="old('email', request('email'))" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="code" :value="__('Kode Reset')" />
            <x-text-input id="code" class="mt-1 block w-full rounded-2xl border-sky-200" type="text" name="code" :value="old('code')" required />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password Baru')" />
            <x-text-input id="password" class="mt-1 block w-full rounded-2xl border-sky-200" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
            <x-text-input id="password_confirmation" class="mt-1 block w-full rounded-2xl border-sky-200" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-6 flex items-center justify-between gap-4">
            <a href="{{ route('password.request') }}" class="text-sm font-semibold text-sky-600">Kirim ulang kode</a>
            <x-primary-button class="rounded-full bg-sky-500 px-5 py-3 text-white hover:bg-sky-600 focus:bg-sky-600">
                Reset password
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
