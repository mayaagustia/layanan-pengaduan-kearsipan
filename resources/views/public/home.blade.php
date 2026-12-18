@extends('layouts.app')

@section('content')
    <section class="bg-[var(--color-primary)] text-white">
        <div class="mx-auto max-w-4xl px-4 py-16 text-center sm:px-6 lg:px-8 lg:py-20">
            <div class="flex flex-col items-center">
                <div class="mb-5 inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-slate-100">
                    Layanan Pengaduan Dinas Kearsipan
                </div>
                <h1 class="max-w-4xl text-3xl font-semibold leading-tight sm:text-4xl md:text-5xl" style="color: #fff; font-family: 'Times New Roman', Times, serif;">
                    Mengalami Kendala Layanan Arsip? Mari Sampaikan dengan Mudah.
                </h1>
                <p class="mt-5 max-w-3xl text-base leading-7 text-slate-200">
                    Laporkan masalah akses dokumen, pencarian arsip, atau pelayanan kami lainnya secara daring. Pantau terus progres laporan Anda dengan transparan hingga tuntas ditangani.
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    <a href="{{ route('pengaduan') }}" class="btn-primary">Sampaikan Pengaduan</a>
                    <a href="{{ route('cek-status') }}" class="btn-secondary border-white bg-white !text-[var(--color-primary-deep)] hover:bg-slate-100">Cek Status</a>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl rounded-2xl border border-[var(--color-primary)]/15 bg-white p-6 shadow-sm sm:p-8">
            <div class="text-center">
                <h2 class="text-2xl font-semibold text-[var(--color-primary-deep)]">Alur pengaduan</h2>
                <div class="mt-6 grid gap-5 text-left sm:grid-cols-2">
                    @foreach ([
                        ['step' => '1', 'title' => 'Ajukan pengaduan', 'desc' => 'Isi form dengan data instansi dan permasalahan yang terjadi.'],
                        ['step' => '2', 'title' => 'Verifikasi', 'desc' => 'Petugas memeriksa kelengkapan dan prioritas pengaduan.'],
                        ['step' => '3', 'title' => 'Penanganan', 'desc' => 'Tim disposisi ke bidang yang tepat dan tindak lanjut dilakukan.'],
                        ['step' => '4', 'title' => 'Laporan hasil', 'desc' => 'Status dan hasil penanganan dapat dipantau hingga selesai.'],
                    ] as $item)
                        <div class="flex gap-4">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[var(--color-accent)] text-sm font-bold text-[var(--color-primary-deep)]">{{ $item['step'] }}</div>
                            <div>
                                <h3 class="text-lg font-semibold text-[var(--color-primary-deep)]">{{ $item['title'] }}</h3>
                                <p class="mt-1 text-sm leading-6 text-[var(--color-muted)]">{{ $item['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="border-t border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <h2 class="text-3xl font-semibold text-[var(--color-primary-deep)]">Kontak Dinas Kearsipan</h2>
                    <div class="mt-6 space-y-4 text-base text-[var(--color-text)]">
                        <p>{{ config('site.address') }}</p>
                        <p>Telp. {{ config('site.phone') }}</p>
                        <p>Email: {{ config('site.email') }}</p>
                        <p>Website: {{ config('site.website') }}</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-[var(--color-background)] p-6">
                    <h3 class="text-xl font-semibold text-[var(--color-primary-deep)]">Jam layanan</h3>
                    <ul class="mt-4 space-y-2 text-sm text-[var(--color-muted)]">
                        <li>Senin - Jumat: 08.00 - 16.00 WIB</li>
                        <li>Istirahat siang: 12.00 - 13.00 WIB</li>
                        <li>Untuk pengaduan online, respon awal dilakukan sesuai SLA.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection
