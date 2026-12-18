@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-8 text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--color-primary)]">Tentang kami</p>
            <h1 class="mt-3 text-3xl font-semibold text-[var(--color-primary-deep)] sm:text-4xl">Dinas Kearsipan Provinsi Sumatera Selatan</h1>
        </div>

        <div class="panel p-5 sm:p-8">
            <p class="text-base leading-8 text-[var(--color-text)]">
                Dinas Kearsipan Provinsi Sumatera Selatan memiliki tugas pokok dalam pengelolaan, pembinaan, dan pengawasan arsip serta layanan pemanfaatan arsip untuk mendukung tata kelola pemerintahan yang akuntabel, transparan, dan efisien.
            </p>
        </div>

        <section class="mt-8">
            <div class="mb-5">
                <p class="text-sm font-semibold uppercase tracking-[0.16em] text-[var(--color-primary)]">Standar Pelayanan 2026</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--color-primary-deep)]">Layanan Kami</h2>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($jenisLayanans as $jenisLayanan)
                    <div class="panel p-5">
                        <p class="text-sm font-semibold text-[var(--color-primary-deep)]">{{ $jenisLayanan->urutan }}. {{ $jenisLayanan->name }}</p>
                    </div>
                @empty
                    <p class="text-sm text-[var(--color-muted)]">Informasi layanan belum tersedia.</p>
                @endforelse
            </div>
            <div class="mt-5 panel p-5">
                <h3 class="font-semibold text-[var(--color-primary-deep)]">Waktu penanganan pengaduan</h3>
                <p class="mt-2 text-sm leading-6 text-[var(--color-text)]">
                    Verifikasi dilakukan maksimal {{ config('sla.verification_days') }} hari kerja.
                    Tanggapan atau penyelesaian dilakukan maksimal {{ config('sla.priorities.Sedang', config('sla.resolution_days')) }} hari kerja untuk prioritas normal dan {{ config('sla.priorities.Tinggi', config('sla.resolution_days')) }} hari kerja untuk prioritas tinggi.
                </p>
            </div>
        </section>

        <div class="mt-8 grid gap-6 md:grid-cols-2">
            <div class="panel p-6">
                <h2 class="text-2xl font-semibold text-[var(--color-primary-deep)]">Tugas pokok</h2>
                <ul class="mt-4 space-y-3 text-sm leading-7 text-[var(--color-text)]">
                    <li>• Menyelenggarakan pembinaan dan pengelolaan kearsipan di lingkungan pemerintahan provinsi.</li>
                    <li>• Mendorong optimalisasi pemanfaatan arsip untuk kebutuhan pelayanan publik.</li>
                    <li>• Melaksanakan pengawasan, retensi, dan pemusnahan arsip sesuai ketentuan.</li>
                    <li>• Menyediakan layanan informasi dan akses arsip kepada masyarakat dan instansi.</li>
                </ul>
            </div>
            <div class="panel p-6">
                <h2 class="text-2xl font-semibold text-[var(--color-primary-deep)]">Bidang</h2>
                <ul class="mt-4 space-y-3 text-sm leading-7 text-[var(--color-text)]">
                    <li>• Sekretariat</li>
                    <li>• Bidang Pembinaan Kearsipan</li>
                    <li>• Bidang Pengelolaan Arsip</li>
                    <li>• Bidang Layanan dan Pemanfaatan Arsip</li>
                    <li>• Bidang Pengawasan Kearsipan</li>
                </ul>
            </div>
        </div>

        <div class="mt-10 panel p-5 sm:p-8" x-data="{ open: 0 }">
            <h2 class="text-2xl font-semibold text-[var(--color-primary-deep)]">FAQ</h2>
            <div class="mt-6 space-y-3">
                @foreach ([
                    ['q' => 'Bagaimana mekanisme pengaduan?', 'a' => 'Pelapor cukup mengisi form pengaduan, mengirimkan data yang dibutuhkan, dan nomor tiket akan diberikan setelah pengajuan diterima.'],
                    ['q' => 'Berapa lama penanganan pengaduan?', 'a' => 'Verifikasi dilakukan maksimal ' . config('sla.verification_days') . ' hari kerja. Tanggapan atau penyelesaian dilakukan maksimal ' . config('sla.priorities.Sedang', config('sla.resolution_days')) . ' hari kerja untuk prioritas normal dan ' . config('sla.priorities.Tinggi', config('sla.resolution_days')) . ' hari kerja untuk prioritas tinggi.'],
                    ['q' => 'Apakah saya perlu akun untuk mengajukan pengaduan?', 'a' => 'Tidak. Pelapor tidak perlu membuat akun. Pengaduan dapat diajukan secara publik dan ditindaklanjuti sesuai statusnya.'],
                    ['q' => 'Bisakah saya melihat status pengaduan?', 'a' => 'Ya, melalui menu cek status dengan nomor tiket dan email pelapor yang sesuai.'],
                ] as $index => $faq)
                    <div class="border-b border-slate-200 pb-3">
                        <button type="button" @click="open = (open === {{ $index }} ? -1 : {{ $index }})" class="flex w-full items-center justify-between gap-4 text-left">
                            <span class="text-base font-semibold text-[var(--color-primary-deep)]">{{ $faq['q'] }}</span>
                            <span class="text-xl text-[var(--color-primary)]" x-text="open === {{ $index }} ? '−' : '+'"></span>
                        </button>
                        <div x-show="open === {{ $index }}" x-transition class="mt-3 text-sm leading-7 text-[var(--color-muted)]">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
