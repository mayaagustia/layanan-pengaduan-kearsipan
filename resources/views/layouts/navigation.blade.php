<nav x-data="{ open: false, scrolled: window.scrollY > 8 }" @scroll.window="scrolled = window.scrollY > 8" :style="{ backgroundColor: scrolled ? '#F1F7F2' : 'var(--color-surface)' }" :class="{ 'shadow-md': scrolled }" class="sticky top-0 z-50 border-b border-slate-200 transition-colors duration-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex min-w-0 shrink-0 items-center gap-3">
                <img src="{{ asset('images/logo-dinas-kearsipan.png') }}" alt="Logo Dinas Kearsipan Provinsi Sumatera Selatan" class="h-11 w-12 shrink-0 object-contain" />
                <span class="min-w-0">
                    <span class="block text-xs font-semibold uppercase tracking-[0.2em] text-[var(--color-primary)]">Sumatera Selatan</span>
                    <span class="block text-base font-semibold text-[var(--color-primary-deep)]">Dinas Kearsipan</span>
                </span>
            </a>

            <div class="hidden items-center gap-2 lg:flex">
                <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-[var(--color-primary)]/10 text-[var(--color-primary-deep)]' : 'text-[var(--color-text)] hover:bg-[var(--color-primary)]/5 hover:text-[var(--color-primary)]' }}">Beranda</a>
                <a href="{{ route('pengaduan') }}" @if (request()->routeIs('pengaduan*')) aria-current="page" @endif class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('pengaduan*') ? 'bg-[var(--color-primary)]/10 text-[var(--color-primary-deep)]' : 'text-[var(--color-text)] hover:bg-[var(--color-primary)]/5 hover:text-[var(--color-primary)]' }}">Pengaduan</a>
                <a href="{{ route('cek-status') }}" @if (request()->routeIs('cek-status')) aria-current="page" @endif class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('cek-status') ? 'bg-[var(--color-primary)]/10 text-[var(--color-primary-deep)]' : 'text-[var(--color-text)] hover:bg-[var(--color-primary)]/5 hover:text-[var(--color-primary)]' }}">Cek Status</a>
                <a href="{{ route('tentang') }}" @if (request()->routeIs('tentang')) aria-current="page" @endif class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('tentang') ? 'bg-[var(--color-primary)]/10 text-[var(--color-primary-deep)]' : 'text-[var(--color-text)] hover:bg-[var(--color-primary)]/5 hover:text-[var(--color-primary)]' }}">Tentang</a>
            </div>

            <div class="hidden shrink-0 items-center gap-3 lg:flex">
                <a href="{{ route('pengaduan') }}" class="rounded-md bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[var(--color-primary-deep)]">Lapor</a>
            </div>

            <div class="-mr-2 flex shrink-0 items-center lg:hidden">
                <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-label="Buka menu navigasi" class="inline-flex items-center justify-center rounded-md p-2 text-[var(--color-primary)] hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-cloak x-show="open" x-transition class="border-t border-slate-200 bg-white lg:hidden">
        <div class="space-y-1 px-4 py-4">
            <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif class="block rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-[var(--color-primary)]/10 text-[var(--color-primary-deep)]' : 'text-[var(--color-text)] hover:bg-[var(--color-primary)]/5 hover:text-[var(--color-primary)]' }}">Beranda</a>
            <a href="{{ route('pengaduan') }}" @if (request()->routeIs('pengaduan*')) aria-current="page" @endif class="block rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('pengaduan*') ? 'bg-[var(--color-primary)]/10 text-[var(--color-primary-deep)]' : 'text-[var(--color-text)] hover:bg-[var(--color-primary)]/5 hover:text-[var(--color-primary)]' }}">Pengaduan</a>
            <a href="{{ route('cek-status') }}" @if (request()->routeIs('cek-status')) aria-current="page" @endif class="block rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('cek-status') ? 'bg-[var(--color-primary)]/10 text-[var(--color-primary-deep)]' : 'text-[var(--color-text)] hover:bg-[var(--color-primary)]/5 hover:text-[var(--color-primary)]' }}">Cek Status</a>
            <a href="{{ route('tentang') }}" @if (request()->routeIs('tentang')) aria-current="page" @endif class="block rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('tentang') ? 'bg-[var(--color-primary)]/10 text-[var(--color-primary-deep)]' : 'text-[var(--color-text)] hover:bg-[var(--color-primary)]/5 hover:text-[var(--color-primary)]' }}">Tentang</a>
            <a href="{{ route('pengaduan') }}" class="block rounded-md bg-[var(--color-primary)] px-4 py-2 text-center text-sm font-semibold text-white">Sampaikan Pengaduan</a>
        </div>
    </div>
</nav>
