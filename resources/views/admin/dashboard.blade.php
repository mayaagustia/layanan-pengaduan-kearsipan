@extends('layouts.admin')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--color-primary)]">Panel internal</p>
                <h1 class="mt-2 text-3xl font-semibold text-[var(--color-primary-deep)]">Ringkasan operasional</h1>
                <p class="mt-2 text-sm text-[var(--color-muted)]">Pantau antrean kerja dan tindak lanjuti pengaduan yang masuk.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.visualisasi') }}" class="btn-secondary">Lihat visualisasi data</a>
                <a href="{{ route('admin.pengaduan.index') }}" class="btn-primary">Kelola semua pengaduan</a>
            </div>
        </div>

        <section>
            <div class="mb-4">
                <p class="text-sm font-semibold uppercase tracking-[0.16em] text-[var(--color-primary)]">Meja kerja Administrator</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--color-primary-deep)]">Perlu tindak lanjut</h2>
            </div>

            <div class="mb-5 grid gap-4 sm:grid-cols-3">
                <a href="{{ route('admin.pengaduan.index', ['status' => 'Baru']) }}" class="panel p-5 transition hover:border-[var(--color-primary)]">
                    <p class="text-sm text-[var(--color-muted)]">Pengaduan baru</p>
                    <p class="mt-2 text-3xl font-bold text-[var(--color-primary)]">{{ $newCount }}</p>
                    <span class="mt-2 inline-block text-xs font-semibold text-[var(--color-primary)]">Lihat dan verifikasi →</span>
                </a>
                <a href="{{ route('admin.pengaduan.index', ['bidang_id' => 'unassigned']) }}" class="panel p-5 transition hover:border-[var(--color-primary)]">
                    <p class="text-sm text-[var(--color-muted)]">Belum didisposisikan</p>
                    <p class="mt-2 text-3xl font-bold text-[var(--color-warning)]">{{ $unassignedCount }}</p>
                    <span class="mt-2 inline-block text-xs font-semibold text-[var(--color-primary)]">Tentukan bidang →</span>
                </a>
                <a href="{{ route('admin.pengaduan.index', ['sla' => 'terlambat']) }}" class="panel p-5 transition hover:border-[var(--color-danger)]">
                    <p class="text-sm text-[var(--color-muted)]">Melewati tenggat SLA</p>
                    <p class="mt-2 text-3xl font-bold text-[var(--color-danger)]">{{ $overdueCount }}</p>
                    <span class="mt-2 inline-block text-xs font-semibold text-[var(--color-primary)]">Prioritaskan penanganan →</span>
                </a>
            </div>

            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-semibold text-[var(--color-primary-deep)]">Pengaduan terbaru</h3>
                        <p class="mt-1 text-xs text-[var(--color-muted)]">Pilih tiket untuk melihat detail dan melakukan tindak lanjut.</p>
                    </div>
                    <a href="{{ route('admin.pengaduan.index') }}" class="text-sm font-semibold text-[var(--color-primary)]">Lihat semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-slate-50 text-[var(--color-muted)]">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Tiket</th>
                                <th class="px-5 py-3 font-semibold">Pengaduan</th>
                                <th class="px-5 py-3 font-semibold">Layanan / kategori / bidang</th>
                                <th class="px-5 py-3 font-semibold">Status</th>
                                <th class="px-5 py-3 font-semibold">Tanggal masuk</th>
                                <th class="px-5 py-3 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentComplaints as $complaint)
                                <tr class="hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-5 py-3 font-semibold text-[var(--color-primary)]">{{ $complaint->ticket_number }}</td>
                                    <td class="min-w-52 px-5 py-3">
                                        <p class="font-medium text-[var(--color-text)]">{{ \Illuminate\Support\Str::limit($complaint->title, 48) }}</p>
                                        <p class="mt-1 text-xs text-[var(--color-muted)]">{{ $complaint->reporter_name }}</p>
                                    </td>
                                    <td class="min-w-48 px-5 py-3">
                                        <p class="font-medium">{{ $complaint->jenisLayanan?->name ?? '-' }}</p>
                                        <p>{{ $complaint->kategori?->name ?? '-' }}</p>
                                        <p class="mt-1 text-xs text-[var(--color-muted)]">{{ $complaint->bidang?->name ?? 'Belum didisposisikan' }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3">
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold">{{ $complaint->status }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3 text-[var(--color-muted)]">{{ $complaint->created_at->translatedFormat('d M Y') }}</td>
                                    <td class="whitespace-nowrap px-5 py-3">
                                        <a href="{{ route('admin.pengaduan.show', $complaint) }}" class="font-semibold text-[var(--color-primary)] hover:underline">Kelola →</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-8 text-center text-[var(--color-muted)]">Belum ada pengaduan masuk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection
