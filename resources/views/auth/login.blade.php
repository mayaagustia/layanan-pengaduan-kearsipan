<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-[var(--color-primary-deep)]">Masuk pengguna</h1>
        <p class="mt-2 text-sm text-[var(--color-muted)]">Masuk ke akun pengguna layanan.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-3">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-[var(--color-primary)] shadow-sm focus:ring-[var(--color-primary)]" name="remember">
                <span class="ms-2 text-sm text-[var(--color-muted)]">Ingat saya</span>
            </label>
            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-[var(--color-primary)] underline-offset-4 hover:underline" href="{{ route('password.request') }}">Lupa kata sandi?</a>
            @endif
        </div>

        <button type="submit" class="btn-primary w-full justify-center">Masuk</button>
    </form>
</x-guest-layout>
