<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Section Title -->
    <div class="mb-6">
        <h2 class="text-xl sm:text-2xl font-bold text-emerald-900 tracking-tight">Masuk ke Akun</h2>
        <p class="text-sm text-stone-500 mt-1">Silakan masukkan kredensial Anda untuk melanjutkan</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-stone-300 text-emerald-600 shadow-sm focus:ring-emerald-500 transition duration-200" name="remember">
                <span class="ms-2 text-sm text-stone-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-3 mt-6">
            @if (Route::has('password.request'))
                <a class="text-sm text-emerald-700 hover:text-emerald-900 font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition duration-200" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="w-full sm:w-auto justify-center">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        <section class="mt-6 rounded-xl border border-emerald-100 bg-emerald-50/70 p-4" aria-labelledby="demo-account-title">
            <h3 id="demo-account-title" class="text-sm font-semibold text-emerald-900">Informasi Akun Demo</h3>
            <p class="mt-1 text-xs text-stone-600">Gunakan akun berikut untuk mencoba aplikasi.</p>

            <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div class="rounded-lg border border-emerald-100 bg-white/80 p-3">
                    <p class="text-xs font-semibold text-emerald-800">Owner</p>
                    <dl class="mt-2 space-y-2 text-xs">
                        <div>
                            <dt class="text-stone-500">Email</dt>
                            <dd class="break-all font-medium text-stone-800">owner@tehsolo.test</dd>
                        </div>
                        <div>
                            <dt class="text-stone-500">Kata sandi</dt>
                            <dd class="font-mono font-medium text-stone-800">password123</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-lg border border-emerald-100 bg-white/80 p-3">
                    <p class="text-xs font-semibold text-emerald-800">Kasir</p>
                    <dl class="mt-2 space-y-2 text-xs">
                        <div>
                            <dt class="text-stone-500">Email</dt>
                            <dd class="break-all font-medium text-stone-800">kasir1@tehsolo.test</dd>
                        </div>
                        <div>
                            <dt class="text-stone-500">Kata sandi</dt>
                            <dd class="font-mono font-medium text-stone-800">password123</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>

        <!-- Register Link -->
        <div class="mt-6 pt-5 border-t border-stone-200 text-center">
            <p class="text-sm text-stone-500">
                Lupa Akun silahkan hubungi 
                <a href="https://wa.me/6289627085170?text={{ urlencode('Halo Bapak Danar, saya lupa akun login MyTehSolo. Mohon bantuannya.') }}" class="font-semibold text-emerald-700 hover:text-emerald-900 transition duration-200" target="_blank" rel="noopener noreferrer">
                    Owner (Bapak Danar)
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
