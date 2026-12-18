@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="panel p-8 text-center">
            <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full bg-[var(--color-success)]/10 text-2xl text-[var(--color-success)]">✓</div>
            <h1 class="text-3xl font-semibold text-[var(--color-primary-deep)]">Pengaduan berhasil dikirim</h1>
            <p class="mt-4 text-base leading-7 text-[var(--color-text)]">
                Terima kasih. Pengaduan Anda telah diterima dan akan segera diverifikasi oleh petugas.
            </p>

            <div class="mt-8 rounded-2xl border border-dashed border-[var(--color-primary)] bg-[var(--color-background)] p-6">
                <p class="text-sm uppercase tracking-[0.18em] text-[var(--color-muted)]">Nomor tiket</p>
                <p class="mt-3 text-3xl font-bold text-[var(--color-primary)]">{{ $pengaduan->ticket_number }}</p>
            </div>

            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route('cek-status') }}" class="btn-secondary">Cek Status</a>
                <a href="{{ route('home') }}" class="btn-primary">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
@endsection
