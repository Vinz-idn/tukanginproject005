<x-guest-layout>
    <div class="flex flex-col items-center p-4 sm:justify-center">
        <div class="mb-8">
            <img src="{{ asset('front_end/images/tukangicon.png') }}" alt="Tukangin Logo" class="logo-hd">
        </div>

        <div class="w-full rounded-[2rem] border border-sky-100 bg-white px-6 py-8 shadow-2xl transition-colors duration-300 sm:max-w-md dark:border-gray-700 dark:bg-gray-800">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-6 text-center">
                    <h2 class="font-['Outfit'] text-3xl font-bold text-slate-900 dark:text-white">Daftar Akun</h2>
                    <p class="mt-2 text-sm text-slate-600 dark:text-gray-400">Bergabunglah dan nikmati kemudahan jasa profesional.</p>
                </div>

                <div class="mt-4">
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-gray-300">Nama Lengkap</label>
                    <input id="name" class="w-full rounded-2xl border-sky-200 bg-white px-4 py-3 text-slate-900 shadow-sm transition focus:border-sky-400 focus:ring-4 focus:ring-sky-100 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:ring-sky-900" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-gray-300">Email / WhatsApp</label>
                    <input id="email" class="w-full rounded-2xl border-sky-200 bg-white px-4 py-3 text-slate-900 shadow-sm transition focus:border-sky-400 focus:ring-4 focus:ring-sky-100 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:ring-sky-900" type="text" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <label for="user_type" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-gray-300">Daftar Sebagai</label>
                    <select id="user_type" name="user_type" class="w-full rounded-2xl border-sky-200 bg-white px-4 py-3 text-slate-900 shadow-sm transition focus:border-sky-400 focus:ring-4 focus:ring-sky-100 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:ring-sky-900">
                        <option value="customer" @selected(old('user_type') === 'customer')>Pelanggan</option>
                        <option value="worker" @selected(old('user_type') === 'worker')>Tukang / Partner</option>
                    </select>
                    <x-input-error :messages="$errors->get('user_type')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-gray-300">Password</label>
                    <input id="password" class="w-full rounded-2xl border-sky-200 bg-white px-4 py-3 text-slate-900 shadow-sm transition focus:border-sky-400 focus:ring-4 focus:ring-sky-100 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:ring-sky-900" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-gray-300">Konfirmasi Password</label>
                    <input id="password_confirmation" class="w-full rounded-2xl border-sky-200 bg-white px-4 py-3 text-slate-900 shadow-sm transition focus:border-sky-400 focus:ring-4 focus:ring-sky-100 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:ring-sky-900" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="mt-8 flex items-center justify-between gap-4">
                    <a class="text-sm font-semibold text-sky-600 transition hover:text-sky-500 dark:text-sky-400" href="{{ route('login') }}">
                        Sudah punya akun?
                    </a>

                    <button type="submit" class="flex justify-center rounded-full bg-sky-500 px-6 py-3 text-sm font-bold text-white shadow-md transition-colors hover:bg-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2">
                        Daftar
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
