<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Panel Internal | {{ config('app.name', 'Layanan Pengaduan Dinas Kearsipan') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[var(--color-background)] text-[var(--color-text)] antialiased">
        <div class="min-h-screen">
            @include('layouts.admin-navigation')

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

            <footer class="border-t border-slate-200 bg-[var(--color-primary-deep)] text-white">
                <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                    <p class="text-sm font-semibold text-white">Dinas Kearsipan Provinsi Sumatera Selatan</p>
                    <p class="text-xs text-white/75">Panel internal untuk Administrator.</p>
                </div>
            </footer>
        </div>
    </body>
</html>
