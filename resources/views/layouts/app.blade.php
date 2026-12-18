<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[var(--color-background)] text-[var(--color-text)] antialiased">
        <div class="min-h-screen">
            @include('layouts.navigation')

            @if (isset($header))
                <header class="border-b border-slate-200 bg-white/80 backdrop-blur-sm">
                    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main>
                @if (View::hasSection('content'))
                    @yield('content')
                @else
                    {{ $slot }}
                @endif
            </main>

            <footer class="border-t border-slate-200 bg-[var(--color-primary)] text-white">
                <div class="mx-auto grid max-w-7xl gap-8 px-4 py-8 sm:px-6 lg:grid-cols-3 lg:px-8">
                    <div>
                        <h3 class="mb-3 text-lg font-semibold text-white">Dinas Kearsipan Provinsi Sumatera Selatan</h3>
                        <p class="text-sm text-slate-200">{{ config('site.address') }}</p>
                    </div>
                    <div>
                        <h4 class="mb-3 text-sm font-semibold uppercase tracking-[0.18em] text-slate-200">Jam Layanan</h4>
                        <p class="text-sm text-slate-200">Senin - Jumat | 08.00 - 16.00 WIB</p>
                    </div>
                    <div>
                        <h4 class="mb-3 text-sm font-semibold uppercase tracking-[0.18em] text-slate-200">Kontak</h4>
                        <p class="text-sm text-slate-200">Telp. {{ config('site.phone') }}</p>
                        <p class="text-sm text-slate-200">Email: {{ config('site.email') }}</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
