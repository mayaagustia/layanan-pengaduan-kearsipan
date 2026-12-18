<nav x-data="{ open: false, scrolled: window.scrollY > 8 }" @scroll.window="scrolled = window.scrollY > 8" :style="{ backgroundColor: scrolled ? '#F1F7F2' : 'var(--color-surface)' }" :class="{ 'shadow-md': scrolled }" class="sticky top-0 z-50 border-b border-slate-200 transition-colors duration-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-20 items-center justify-between gap-4 py-3">
            <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 shrink-0 items-center gap-3">
                <img src="{{ asset('images/logo-dinas-kearsipan.png') }}" alt="Logo Dinas Kearsipan Provinsi Sumatera Selatan" class="h-11 w-12 shrink-0 object-contain" />
                <span class="min-w-0">
                    <span class="block text-xs font-semibold uppercase tracking-[0.2em] text-[var(--color-primary)]">Panel Internal</span>
                    <span class="block text-base font-semibold text-[var(--color-primary-deep)]">Dinas Kearsipan</span>
                </span>
            </a>

            <div class="hidden items-center gap-2 lg:flex">
                <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-[var(--color-primary)]/10 text-[var(--color-primary-deep)]' : 'text-[var(--color-text)] hover:bg-[var(--color-primary)]/5 hover:text-[var(--color-primary)]' }}">Ringkasan</a>
                <a href="{{ route('admin.pengaduan.index') }}" @if (request()->routeIs('admin.pengaduan.*')) aria-current="page" @endif class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.pengaduan.*') ? 'bg-[var(--color-primary)]/10 text-[var(--color-primary-deep)]' : 'text-[var(--color-text)] hover:bg-[var(--color-primary)]/5 hover:text-[var(--color-primary)]' }}">Kelola Pengaduan</a>
                <a href="{{ route('admin.visualisasi') }}" @if (request()->routeIs('admin.visualisasi*')) aria-current="page" @endif class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.visualisasi*') ? 'bg-[var(--color-primary)]/10 text-[var(--color-primary-deep)]' : 'text-[var(--color-text)] hover:bg-[var(--color-primary)]/5 hover:text-[var(--color-primary)]' }}">Visualisasi</a>
                <a href="{{ route('admin.jenis-layanan.index') }}" @if (request()->routeIs('admin.jenis-layanan.*')) aria-current="page" @endif class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.jenis-layanan.*') ? 'bg-[var(--color-primary)]/10 text-[var(--color-primary-deep)]' : 'text-[var(--color-text)] hover:bg-[var(--color-primary)]/5 hover:text-[var(--color-primary)]' }}">Jenis Layanan</a>
            </div>

            <div class="hidden shrink-0 items-center gap-4 lg:flex">
                <span class="max-w-40 truncate text-sm font-medium text-[var(--color-muted)]">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-md bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[var(--color-primary-deep)]">Keluar</button>
                </form>
            </div>

            <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-label="Buka menu panel internal" class="inline-flex shrink-0 items-center justify-center rounded-md p-2 text-[var(--color-primary)] hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] lg:hidden">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div x-cloak x-show="open" x-transition class="border-t border-slate-200 bg-white lg:hidden">
        <div class="space-y-1 px-4 py-4">
            <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif class="block rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-[var(--color-primary)]/10 text-[var(--color-primary-deep)]' : 'text-[var(--color-text)] hover:bg-[var(--color-primary)]/5 hover:text-[var(--color-primary)]' }}">Ringkasan</a>
            <a href="{{ route('admin.pengaduan.index') }}" @if (request()->routeIs('admin.pengaduan.*')) aria-current="page" @endif class="block rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.pengaduan.*') ? 'bg-[var(--color-primary)]/10 text-[var(--color-primary-deep)]' : 'text-[var(--color-text)] hover:bg-[var(--color-primary)]/5 hover:text-[var(--color-primary)]' }}">Kelola Pengaduan</a>
            <a href="{{ route('admin.visualisasi') }}" @if (request()->routeIs('admin.visualisasi*')) aria-current="page" @endif class="block rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.visualisasi*') ? 'bg-[var(--color-primary)]/10 text-[var(--color-primary-deep)]' : 'text-[var(--color-text)] hover:bg-[var(--color-primary)]/5 hover:text-[var(--color-primary)]' }}">Visualisasi</a>
            <a href="{{ route('admin.jenis-layanan.index') }}" @if (request()->routeIs('admin.jenis-layanan.*')) aria-current="page" @endif class="block rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.jenis-layanan.*') ? 'bg-[var(--color-primary)]/10 text-[var(--color-primary-deep)]' : 'text-[var(--color-text)] hover:bg-[var(--color-primary)]/5 hover:text-[var(--color-primary)]' }}">Jenis Layanan</a>
            <form method="POST" action="{{ route('logout') }}" class="pt-2">
                @csrf
                <button type="submit" class="w-full rounded-md bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">Keluar dari panel internal</button>
            </form>
        </div>
    </div>
</nav>
