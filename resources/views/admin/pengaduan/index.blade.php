@extends('layouts.admin')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-col items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--color-primary)]">Daftar pengaduan</p>
                <h1 class="mt-2 text-3xl font-semibold text-[var(--color-primary-deep)]">Daftar pengaduan masuk</h1>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn-secondary justify-center sm:justify-start">Kembali ke dashboard</a>
        </div>

        <div x-data="{ compact: false, expanded: false }" @scroll.window="compact = window.scrollY > 260; if (!compact) expanded = false" style="background-color: #E8F1E9" class="panel !rounded-none sticky top-24 z-40 p-4 transition-colors duration-200 sm:p-5">
            <div x-cloak x-show="compact" x-transition class="mb-3 flex items-center justify-between gap-3">
                <h2 class="text-sm font-semibold text-[var(--color-primary-deep)]">Filter daftar pengaduan</h2>
                <button type="button" @click="expanded = !expanded" :aria-expanded="expanded.toString()" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-[var(--color-primary-deep)] transition hover:bg-slate-50">
                    <span x-text="expanded ? 'Tutup filter' : 'Tampilkan filter'">Tampilkan filter</span>
                </button>
            </div>
            <form x-show="!compact || expanded" x-transition method="GET" class="grid gap-4 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-9">
                <div class="lg:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-[var(--color-text)]">Pencarian</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nomor tiket / judul / pelapor" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-[var(--color-text)]">Status</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                        <option value="">Semua</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-[var(--color-text)]">Jenis layanan</label>
                    <select name="jenis_layanan_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                        <option value="">Semua</option>
                        @foreach ($jenisLayanans as $jenisLayanan)
                            <option value="{{ $jenisLayanan->id }}" {{ request('jenis_layanan_id') == $jenisLayanan->id ? 'selected' : '' }}>{{ $jenisLayanan->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-[var(--color-text)]">Kategori</label>
                    <select name="kategori_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                        <option value="">Semua</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-[var(--color-text)]">Dari tanggal</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-[var(--color-text)]">Sampai tanggal</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-[var(--color-text)]">Bidang</label>
                    <select name="bidang_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                        <option value="">Semua</option>
                        <option value="unassigned" {{ request('bidang_id') === 'unassigned' ? 'selected' : '' }}>Belum didisposisikan</option>
                        @foreach ($bidangs as $bidang)
                            <option value="{{ $bidang->id }}" {{ request('bidang_id') == $bidang->id ? 'selected' : '' }}>{{ $bidang->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="btn-primary w-full">Filter</button>
                </div>
                @if (request()->hasAny(['search', 'status', 'jenis_layanan_id', 'kategori_id', 'bidang_id', 'date_from', 'date_to', 'sla']))
                    <div class="flex items-end">
                        <a href="{{ route('admin.pengaduan.index') }}" class="btn-secondary w-full">Hapus filter</a>
                    </div>
                @endif
            </form>
        </div>

        <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-[var(--color-text)]">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Ticket</th>
                            <th class="px-4 py-3 font-semibold">Judul</th>
                            <th class="px-4 py-3 font-semibold">Jenis layanan</th>
                            <th class="px-4 py-3 font-semibold">Kategori</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Bidang</th>
                            <th class="px-4 py-3 font-semibold">Tanggal</th>
                            <th class="px-4 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($pengaduans as $pengaduan)
                            <tr>
                                <td class="px-4 py-3 font-medium text-[var(--color-primary)]">{{ $pengaduan->ticket_number }}</td>
                                <td class="px-4 py-3">{{ \Illuminate\Support\Str::limit($pengaduan->title, 50) }}</td>
                                <td class="px-4 py-3">{{ $pengaduan->jenisLayanan?->name ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $pengaduan->kategori?->name ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold text-[var(--color-text)]">{{ $pengaduan->status }}</span>
                                </td>
                                <td class="px-4 py-3">{{ $pengaduan->bidang?->name ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $pengaduan->created_at->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.pengaduan.show', $pengaduan) }}" class="text-sm font-semibold text-[var(--color-primary)]">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-6 text-center text-[var(--color-muted)]">Belum ada pengaduan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $pengaduans->links() }}
        </div>
    </div>
@endsection
