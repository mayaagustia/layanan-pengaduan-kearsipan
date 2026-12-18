<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Masuk Panel Internal | {{ config('app.name', 'Layanan Pengaduan Dinas Kearsipan') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[var(--color-background)] text-[var(--color-text)] antialiased">
        <main class="flex min-h-screen flex-col items-center justify-center px-4 py-10 sm:px-6">
            <div class="mb-6 flex items-center gap-3">
                <img src="{{ asset('images/logo-dinas-kearsipan.png') }}" alt="Logo Dinas Kearsipan Provinsi Sumatera Selatan" class="h-14 w-12 object-contain">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[var(--color-primary)]">Akses terbatas</p>
                    <p class="text-base font-semibold text-[var(--color-primary-deep)]">Panel Internal Dinas Kearsipan</p>
                </div>
            </div>
            <div class="w-full max-w-md rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                @yield('content')
            </div>
        </main>
    </body>
</html>
