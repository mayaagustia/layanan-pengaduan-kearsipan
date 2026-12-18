@extends('layouts.admin')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-col items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--color-primary)]">Administrasi</p>
                <h1 class="mt-2 text-3xl font-semibold text-[var(--color-primary-deep)]">Kelola Jenis Layanan</h1>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn-secondary justify-center sm:justify-start">Kembali ke dashboard</a>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <section x-data="{ compact: false, expanded: false }" @scroll.window="compact = window.scrollY > 260; if (!compact) expanded = false" style="background-color: #E8F1E9" class="panel !rounded-none sticky top-24 z-40 p-5 transition-colors duration-200 sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-lg font-semibold text-[var(--color-primary-deep)]">Tambah jenis layanan</h2>
                <button x-cloak x-show="compact" x-transition type="button" @click="expanded = !expanded" :aria-expanded="expanded.toString()" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-[var(--color-primary-deep)] transition hover:bg-slate-50">
                    <span x-text="expanded ? 'Tutup form' : 'Tampilkan form'">Tampilkan form</span>
                </button>
            </div>
            <form x-show="!compact || expanded" x-transition method="POST" action="{{ route('admin.jenis-layanan.store') }}" class="mt-4 grid gap-4 sm:grid-cols-[1fr_10rem_auto_auto] sm:items-end">
                @csrf
                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Nama layanan</label>
                    <input id="name" name="name" value="{{ old('name') }}" required maxlength="255" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
                </div>
                <div>
                    <label for="urutan" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Urutan</label>
                    <input id="urutan" name="urutan" type="number" min="1" max="65535" value="{{ old('urutan', $jenisLayanans->count() + 1) }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
                </div>
                <label class="flex items-center gap-2 pb-2 text-sm text-[var(--color-text)]">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]" />
                    Aktif
                </label>
                <button type="submit" class="btn-primary justify-center">Tambah</button>
            </form>
        </section>

        <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-[var(--color-text)]">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Urutan</th>
                            <th class="px-4 py-3 font-semibold">Nama layanan</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Pengaduan terkait</th>
                            <th class="px-4 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($jenisLayanans as $jenisLayanan)
                            <tr>
                                <td class="px-4 py-3">{{ $jenisLayanan->urutan }}</td>
                                <td class="px-4 py-3 font-medium">{{ $jenisLayanan->name }}</td>
                                <td class="px-4 py-3">{{ $jenisLayanan->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                                <td class="px-4 py-3">{{ $jenisLayanan->pengaduans_count }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('admin.jenis-layanan.edit', $jenisLayanan) }}" class="font-semibold text-[var(--color-primary)]">Ubah</a>
                                        <form method="POST" action="{{ route('admin.jenis-layanan.destroy', $jenisLayanan) }}" onsubmit="return confirm('Hapus jenis layanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-semibold text-red-700">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-[var(--color-muted)]">Belum ada jenis layanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="mt-6">{{ $jenisLayanans->links() }}</div>
    </div>
@endsection
