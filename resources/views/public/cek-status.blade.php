@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <section class="panel p-6 sm:p-8">
            <div class="mb-6">
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--color-primary)]">Cek status</p>
                <h1 class="mt-2 text-3xl font-semibold text-[var(--color-primary-deep)]">Pelacakan pengaduan</h1>
                <p class="mt-3 text-sm leading-6 text-[var(--color-muted)]">Masukkan nomor tiket dan email yang digunakan saat mengirim pengaduan untuk melihat perkembangannya.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pengaduan.status') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="status_ticket_number" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Nomor tiket</label>
                    <input id="status_ticket_number" name="ticket_number" value="{{ old('ticket_number') }}" placeholder="ADU-202611-0001" autocomplete="off" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]/10" required />
                </div>
                <div>
                    <label for="status_email" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Email pelapor</label>
                    <input id="status_email" type="email" name="reporter_email" value="{{ old('reporter_email') }}" autocomplete="email" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]/10" required />
                </div>
                <button type="submit" class="btn-primary w-full justify-center">Cek Status Pengaduan</button>
            </form>

            @if (isset($pengaduan))
                <div class="mt-8 rounded-xl border border-slate-200 bg-[var(--color-background)] p-5 sm:p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[var(--color-muted)]">Hasil status</p>
                    <h2 class="mt-2 text-xl font-semibold text-[var(--color-primary-deep)]">{{ $pengaduan->ticket_number }}</h2>
                    <p class="mt-2 text-sm text-[var(--color-text)]">Judul: {{ $pengaduan->title }}</p>
                    <p class="mt-1 text-sm text-[var(--color-text)]">Jenis layanan: {{ $pengaduan->jenisLayanan?->name ?? '-' }}</p>
                    <p class="mt-1 text-sm text-[var(--color-text)]">Kategori masalah: {{ $pengaduan->kategori?->name ?? '-' }}</p>
                    <p class="mt-1 text-sm text-[var(--color-text)]">Status: <span class="font-semibold">{{ $pengaduan->status }}</span></p>

                    @if ($pengaduan->riwayatStatus->isNotEmpty())
                        <div class="mt-5 space-y-4 border-t border-slate-200 pt-4">
                            @foreach ($pengaduan->riwayatStatus->sortByDesc('created_at') as $history)
                                <div class="relative pl-5">
                                    <span class="absolute left-0 top-2 h-2.5 w-2.5 rounded-full bg-[var(--color-accent)]"></span>
                                    <p class="text-sm font-semibold text-[var(--color-primary-deep)]">{{ $history->to_status }}</p>
                                    <p class="text-xs text-[var(--color-muted)]">{{ $history->created_at->copy()->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB</p>
                                    @if ($history->note)
                                        <p class="mt-1 text-xs text-[var(--color-text)]">{{ $history->note }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            <p class="mt-6 text-center text-sm text-[var(--color-muted)]">Belum menyampaikan pengaduan?
                <a href="{{ route('pengaduan') }}" class="font-semibold text-[var(--color-primary)] hover:underline">Sampaikan pengaduan</a>
            </p>
        </section>
    </div>
@endsection
