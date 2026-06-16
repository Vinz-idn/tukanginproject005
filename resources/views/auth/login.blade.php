<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="flex flex-col items-center p-4 sm:justify-center">
        <div class="mb-8">
            <img src="{{ asset('front_end/images/tukangicon.png') }}" alt="Tukangin Logo" class="logo-hd">
        </div>

        <div class="w-full rounded-[2rem] border border-sky-100 bg-white px-6 py-8 shadow-2xl transition-colors duration-300 sm:max-w-md dark:border-gray-700 dark:bg-gray-800">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-6 text-center">
                    <h2 class="font-['Outfit'] text-3xl font-bold text-slate-900 dark:text-white">Masuk</h2>
                    <p class="mt-2 text-sm text-slate-600 dark:text-gray-400">Pantau request dan kelola marketplace dari satu tempat.</p>
                </div>

                <div class="mt-6">
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-gray-300">Email / WhatsApp</label>
                    <input id="email" class="w-full rounded-2xl border-sky-200 bg-white px-4 py-3 text-slate-900 shadow-sm transition focus:border-sky-400 focus:ring-4 focus:ring-sky-100 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:ring-sky-900" type="text" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-gray-300">Password</label>
                    <input id="password" class="w-full rounded-2xl border-sky-200 bg-white px-4 py-3 text-slate-900 shadow-sm transition focus:border-sky-400 focus:ring-4 focus:ring-sky-100 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:ring-sky-900"
                                    type="password"
                                    name="password"
                                    required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="mt-6 flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-sky-300 text-sky-600 shadow-sm focus:ring-sky-500" name="remember">
                        <span class="ms-2 text-sm text-slate-600 dark:text-gray-400">Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm font-semibold text-sky-600 transition hover:text-sky-500 dark:text-sky-400" href="{{ route('password.request') }}">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <div class="mt-8">
                    <button type="submit" class="flex w-full justify-center rounded-full border border-transparent bg-sky-500 px-4 py-3 text-sm font-bold text-white shadow-md transition-colors hover:bg-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2">
                        Masuk Sekarang
                    </button>
                </div>

                <p class="mt-5 text-center text-sm text-slate-600 dark:text-gray-400">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-sky-600 transition hover:text-sky-500 dark:text-sky-400">
                        Daftar akun
                    </a>
                </p>
            </form>
        </div>
    </div>
</x-guest-layout>
