@extends('layouts.admin')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-col items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--color-primary)]">Detail pengaduan</p>
                <h1 class="mt-2 text-3xl font-semibold text-[var(--color-primary-deep)]">{{ $pengaduan->ticket_number }}</h1>
            </div>
            <a href="{{ route('admin.pengaduan.index') }}" class="btn-secondary justify-center sm:justify-start">Kembali ke daftar</a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
            <div class="space-y-6">
                <div class="panel p-6">
                    <div class="flex flex-wrap gap-3">
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-[var(--color-text)]">{{ $pengaduan->status }}</span>
                        <span class="rounded-full bg-[var(--color-primary)]/10 px-3 py-1 text-xs font-semibold text-[var(--color-primary)]">Prioritas: {{ $pengaduan->priority }}</span>
                    </div>
                    <h2 class="mt-4 text-2xl font-semibold text-[var(--color-primary-deep)]">{{ $pengaduan->title }}</h2>
                    <div class="mt-3 flex flex-wrap gap-x-6 gap-y-2 text-sm text-[var(--color-muted)]">
                        <p>Jenis layanan: <span class="font-medium text-[var(--color-text)]">{{ $pengaduan->jenisLayanan?->name ?? '-' }}</span></p>
                        <p>Kategori masalah: <span class="font-medium text-[var(--color-text)]">{{ $pengaduan->kategori?->name ?? '-' }}</span></p>
                    </div>
                    <p class="mt-4 leading-7 text-[var(--color-text)]">{{ $pengaduan->description }}</p>
                </div>

                <div class="panel p-6">
                    <h3 class="text-xl font-semibold text-[var(--color-primary-deep)]">Data pelapor</h3>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div><p class="text-xs uppercase tracking-[0.16em] text-[var(--color-muted)]">Nama pelapor</p><p class="mt-1 text-sm text-[var(--color-text)]">{{ $pengaduan->reporter_name }}</p></div>
                        <div><p class="text-xs uppercase tracking-[0.16em] text-[var(--color-muted)]">Instansi</p><p class="mt-1 text-sm text-[var(--color-text)]">{{ $pengaduan->institution_name }}</p></div>
                        <div><p class="text-xs uppercase tracking-[0.16em] text-[var(--color-muted)]">Jenis instansi</p><p class="mt-1 text-sm text-[var(--color-text)]">{{ $pengaduan->institution_type }}</p></div>
                        <div><p class="text-xs uppercase tracking-[0.16em] text-[var(--color-muted)]">Jabatan</p><p class="mt-1 text-sm text-[var(--color-text)]">{{ $pengaduan->reporter_position }}</p></div>
                        <div><p class="text-xs uppercase tracking-[0.16em] text-[var(--color-muted)]">Email</p><p class="mt-1 text-sm text-[var(--color-text)]">{{ $pengaduan->reporter_email }}</p></div>
                        <div><p class="text-xs uppercase tracking-[0.16em] text-[var(--color-muted)]">Nomor HP</p><p class="mt-1 text-sm text-[var(--color-text)]">{{ $pengaduan->reporter_phone }}</p></div>
                    </div>
                </div>

                <div class="panel p-6">
                    <h3 class="text-xl font-semibold text-[var(--color-primary-deep)]">Riwayat status</h3>
                    <div class="mt-5 space-y-4">
                        @forelse ($pengaduan->riwayatStatus->sortByDesc('created_at') as $history)
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-sm font-semibold text-[var(--color-primary-deep)]">{{ $history->to_status }}</p>
                                    <span class="text-xs text-[var(--color-muted)]">{{ $history->created_at->copy()->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB</span>
                                </div>
                                @if ($history->note)
                                    <p class="mt-2 text-sm text-[var(--color-text)]">{{ $history->note }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-[var(--color-muted)]">Belum ada riwayat.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <aside class="space-y-6">
                <div class="panel border-emerald-200 bg-emerald-50 p-6">
                    <h3 class="text-xl font-semibold text-[var(--color-primary-deep)]">Tindak lanjut</h3>
                    <form action="{{ route('admin.pengaduan.update-status', $pengaduan) }}" method="POST" class="mt-5 space-y-4">
                        @csrf
                        <div>
                            <label class="mb-2 block text-sm font-medium text-[var(--color-text)]">Jenis layanan yang dikeluhkan</label>
                            <p class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-[var(--color-text)]">{{ $pengaduan->jenisLayanan?->name ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-[var(--color-text)]">Kategori masalah</label>
                            <p class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-[var(--color-text)]">{{ $pengaduan->kategori?->name ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-[var(--color-text)]">Status</label>
                            <select name="status" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" {{ $pengaduan->status == $status ? 'selected' : '' }}>{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-[var(--color-text)]">Disposisi bidang</label>
                            <select name="bidang_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                <option value="">Belum ditentukan</option>
                                @foreach ($bidangs as $bidang)
                                    <option value="{{ $bidang->id }}" {{ $pengaduan->bidang_id == $bidang->id ? 'selected' : '' }}>{{ $bidang->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-[var(--color-text)]">Prioritas</label>
                            <select name="priority" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                @foreach ($priorities as $priority)
                                    <option value="{{ $priority }}" {{ $pengaduan->priority == $priority ? 'selected' : '' }}>{{ $priority }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-[var(--color-text)]">Tanggapan untuk pelapor</label>
                            <textarea name="response" rows="3" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"></textarea>
                        </div>
                        <button type="submit" class="btn-primary w-full justify-center">Simpan perubahan</button>
                    </form>
                </div>

                <div class="panel border-emerald-200 bg-emerald-50 p-6">
                    <h3 class="text-xl font-semibold text-[var(--color-primary-deep)]">Lampiran</h3>
                    <div class="mt-4 space-y-3">
                        @forelse ($pengaduan->lampirans as $lampiran)
                            <a href="{{ route('admin.pengaduan.lampiran.download', [$pengaduan, $lampiran]) }}" class="block rounded-lg border border-slate-200 px-3 py-2 text-sm text-[var(--color-primary)] hover:bg-slate-50">
                                {{ $lampiran->original_name }}
                                <span class="ml-1 text-xs text-[var(--color-muted)]">({{ number_format($lampiran->size / 1024, 0) }} KB · unduh)</span>
                            </a>
                        @empty
                            <p class="text-sm text-[var(--color-muted)]">Tidak ada lampiran.</p>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
