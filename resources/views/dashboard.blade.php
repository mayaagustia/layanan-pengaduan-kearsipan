@extends($isInternal ? 'layouts.admin' : 'layouts.app')

@php
    $selectedStartMonth = $startMonth ?? 1;
    $selectedEndMonth = $endMonth ?? 12;
@endphp

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-7 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--color-primary)]">
                    {{ $isInternal ? 'Analitik internal' : 'Dashboard publik' }}
                </p>
                <h1 class="mt-2 text-3xl font-semibold text-[var(--color-primary-deep)]">Visualisasi Pengaduan dan Kepuasan Masyarakat</h1>
                <p class="mt-2 max-w-3xl text-sm leading-6 text-[var(--color-muted)]">Data ditampilkan dalam bentuk agregat tanpa identitas pelapor. Gunakan filter tahun dan bulan untuk melihat periode yang diperlukan.</p>
            </div>
            @if ($isInternal)
                <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Kembali ke ringkasan operasional</a>
            @endif
        </div>

        <form id="periodFilter" class="panel mb-6 grid gap-4 p-5 sm:grid-cols-2 {{ $isInternal ? 'lg:grid-cols-4' : 'lg:grid-cols-3' }} lg:items-end">
            <div class="min-w-0">
                <label for="yearFilter" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Tahun</label>
                <select id="yearFilter" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                    @for ($yearOption = $latestYear; $yearOption >= $firstYear; $yearOption--)
                        <option value="{{ $yearOption }}" @selected($yearOption === $year)>{{ $yearOption }}</option>
                    @endfor
                </select>
            </div>
            @if ($isInternal)
                <div class="min-w-0">
                    <label for="startMonthFilter" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Dari bulan</label>
                    <select id="startMonthFilter" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                        @foreach (['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $index => $monthName)
                            <option value="{{ $index + 1 }}" @selected($selectedStartMonth === $index + 1)>{{ $monthName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="min-w-0">
                    <label for="endMonthFilter" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Sampai bulan</label>
                    <select id="endMonthFilter" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                        @foreach (['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $index => $monthName)
                            <option value="{{ $index + 1 }}" @selected($selectedEndMonth === $index + 1)>{{ $monthName }}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <div class="min-w-0">
                    <label for="monthFilter" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Bulan</label>
                    <select id="monthFilter" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                        <option value="">Semua bulan</option>
                        @foreach (['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $index => $monthName)
                            <option value="{{ $index + 1 }}" @selected((string) $month === (string) ($index + 1))>{{ $monthName }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <button type="submit" class="btn-primary min-h-[42px] w-full justify-center py-2.5">Tampilkan data</button>
            <p class="text-xs leading-4 text-[var(--color-muted)] sm:col-span-2 {{ $isInternal ? 'lg:col-span-4' : 'lg:col-span-3' }}">Pilih satu dari lima tahun terakhir.</p>
        </form>

        <div id="errorState" class="mb-6 hidden rounded-lg border border-[var(--color-danger)]/30 bg-[var(--color-danger)]/5 px-4 py-3 text-sm text-[var(--color-danger)]" role="alert"></div>
        <div id="loadingState" class="mb-6 grid animate-pulse gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-live="polite">
            @for ($i = 0; $i < 4; $i++)
                <div class="h-24 rounded-xl bg-slate-200"></div>
            @endfor
        </div>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan periode">
            <article class="panel p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[var(--color-muted)]">Total pengaduan</p>
                <p class="mt-3 text-3xl font-bold text-[var(--color-primary)]" data-metric="total">0</p>
            </article>
            <article class="panel p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[var(--color-muted)]">Pengaduan selesai</p>
                <p class="mt-3 text-3xl font-bold text-[var(--color-success)]"><span data-metric="completed">0</span> <span class="text-base font-medium text-[var(--color-muted)]">(<span data-metric="completed_percent">0%</span>)</span></p>
            </article>
            <article class="panel p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[var(--color-muted)]">Rata-rata waktu penyelesaian</p>
                <p class="mt-3 text-3xl font-bold text-[var(--color-warning)]"><span data-metric="avg_resolution_days">—</span> <span class="text-base font-medium text-[var(--color-muted)]">hari kerja</span></p>
            </article>
            <article class="panel p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[var(--color-muted)]">Indeks Kepuasan Masyarakat</p>
                <p class="mt-3 text-3xl font-bold text-[var(--color-primary)]"><span data-metric="ikm">—</span> <span class="text-base font-semibold" data-metric="quality">—</span></p>
                <p class="mt-1 text-xs text-[var(--color-muted)]"><span data-metric="respondents">0</span> responden</p>
            </article>
        </section>

        <div id="periodLabel" class="mt-5 text-sm font-medium text-[var(--color-muted)]" aria-live="polite"></div>
        <div class="mt-5 grid gap-6 lg:grid-cols-2">
            <section class="panel p-5 sm:p-6 lg:col-span-2" data-chart-panel="monthly">
                <h2 class="text-xl font-semibold text-[var(--color-primary-deep)]">Jumlah Pengaduan per Bulan</h2>
                <p class="mt-1 text-sm text-[var(--color-muted)]">Jumlah pengaduan yang dibuat pada setiap bulan di tahun terpilih.</p>
                <p class="mt-2 text-sm font-medium text-[var(--color-primary)]" data-note="monthly"></p>
                <div class="relative mt-5 h-72"><div class="chart-skeleton absolute inset-0 animate-pulse rounded-lg bg-slate-100"></div><p class="chart-empty hidden py-12 text-center text-sm text-[var(--color-muted)]">Belum ada data untuk periode ini</p><canvas aria-label="Grafik jumlah pengaduan per bulan"></canvas></div>
                <details class="mt-4"><summary class="cursor-pointer text-sm font-semibold text-[var(--color-primary)]">Lihat data</summary><div class="table-wrap mt-3 overflow-x-auto"></div></details>
            </section>

            <section class="panel p-5 sm:p-6" data-chart-panel="categories">
                <h2 class="text-xl font-semibold text-[var(--color-primary-deep)]">Kategori Pengaduan</h2>
                <p class="mt-1 text-sm text-[var(--color-muted)]">Jenis masalah yang paling banyak dilaporkan.</p>
                <div class="relative mt-5 h-80"><div class="chart-skeleton absolute inset-0 animate-pulse rounded-lg bg-slate-100"></div><p class="chart-empty hidden py-12 text-center text-sm text-[var(--color-muted)]">Belum ada data untuk periode ini</p><canvas aria-label="Grafik kategori pengaduan"></canvas></div>
                <details class="mt-4"><summary class="cursor-pointer text-sm font-semibold text-[var(--color-primary)]">Lihat data</summary><div class="table-wrap mt-3 overflow-x-auto"></div></details>
            </section>

            <section class="panel p-5 sm:p-6" data-chart-panel="status">
                <h2 class="text-xl font-semibold text-[var(--color-primary-deep)]">Status Pengaduan</h2>
                <p class="mt-1 text-sm text-[var(--color-muted)]">Perbandingan kelompok status tindak lanjut pengaduan.</p>
                <div class="relative mt-5 h-80"><div class="chart-skeleton absolute inset-0 animate-pulse rounded-lg bg-slate-100"></div><p class="chart-empty hidden py-12 text-center text-sm text-[var(--color-muted)]">Belum ada data untuk periode ini</p><canvas aria-label="Grafik status pengaduan"></canvas></div>
                <p class="mt-3 text-xs text-[var(--color-muted)]" data-note="rejected"></p>
                <details class="mt-4"><summary class="cursor-pointer text-sm font-semibold text-[var(--color-primary)]">Lihat data</summary><div class="table-wrap mt-3 overflow-x-auto"></div></details>
            </section>

            <section class="panel p-5 sm:p-6" data-chart-panel="resolution">
                <h2 class="text-xl font-semibold text-[var(--color-primary-deep)]">Waktu Penyelesaian</h2>
                <p class="mt-1 text-sm text-[var(--color-muted)]">Rata-rata hari kerja penyelesaian pengaduan selesai dibanding target SLA.</p>
                <div class="relative mt-5 h-80"><div class="chart-skeleton absolute inset-0 animate-pulse rounded-lg bg-slate-100"></div><p class="chart-empty hidden py-12 text-center text-sm text-[var(--color-muted)]">Belum ada data untuk periode ini</p><canvas aria-label="Grafik waktu penyelesaian pengaduan"></canvas></div>
                <p class="mt-3 text-xs text-[var(--color-muted)]" data-note="on-time"></p>
                <details class="mt-4"><summary class="cursor-pointer text-sm font-semibold text-[var(--color-primary)]">Lihat data</summary><div class="table-wrap mt-3 overflow-x-auto"></div></details>
            </section>

            <section class="panel p-5 sm:p-6" data-chart-panel="skm">
                <h2 class="text-xl font-semibold text-[var(--color-primary-deep)]">Kepuasan Masyarakat (SKM)</h2>
                <p class="mt-1 text-sm text-[var(--color-muted)]">Rata-rata nilai sembilan unsur pelayanan pada skala 1 sampai 4.</p>
                <div class="mt-4 rounded-xl bg-[var(--color-background)] p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[var(--color-muted)]">IKM dan mutu</p>
                    <p class="mt-1 text-3xl font-bold text-[var(--color-primary)]"><span data-skm="ikm">—</span> <span class="text-xl" data-skm="quality">—</span></p>
                    <p class="mt-1 text-sm text-[var(--color-muted)]"><span data-skm="respondents">0</span> responden</p>
                </div>
                <div class="relative mt-5 h-80"><div class="chart-skeleton absolute inset-0 animate-pulse rounded-lg bg-slate-100"></div><p class="chart-empty hidden py-12 text-center text-sm text-[var(--color-muted)]">Belum ada data untuk periode ini</p><canvas aria-label="Grafik nilai rata-rata sembilan unsur SKM"></canvas></div>
                <details class="mt-4"><summary class="cursor-pointer text-sm font-semibold text-[var(--color-primary)]">Lihat data</summary><div class="table-wrap mt-3 overflow-x-auto"></div></details>
            </section>

            <section class="panel p-5 sm:p-6 lg:col-span-2" data-chart-panel="services">
                <h2 class="text-xl font-semibold text-[var(--color-primary-deep)]">Pengaduan berdasarkan Jenis Layanan</h2>
                <p class="mt-1 text-sm text-[var(--color-muted)]">Layanan Dinas yang dikeluhkan, diurutkan dari jumlah pengaduan terbanyak.</p>
                <div class="relative mt-5 h-96"><div class="chart-skeleton absolute inset-0 animate-pulse rounded-lg bg-slate-100"></div><p class="chart-empty hidden py-12 text-center text-sm text-[var(--color-muted)]">Belum ada data untuk periode ini</p><canvas aria-label="Grafik pengaduan menurut jenis layanan"></canvas></div>
                <details class="mt-4"><summary class="cursor-pointer text-sm font-semibold text-[var(--color-primary)]">Lihat data</summary><div class="table-wrap mt-3 overflow-x-auto"></div></details>
            </section>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const dataUrl = @json($dataUrl);
            const isInternal = @json($isInternal);
            const yearFilter = document.getElementById('yearFilter');
            const monthFilter = document.getElementById('monthFilter');
            const startMonthFilter = document.getElementById('startMonthFilter');
            const endMonthFilter = document.getElementById('endMonthFilter');
            const loadingState = document.getElementById('loadingState');
            const errorState = document.getElementById('errorState');
            const charts = {};
            const colors = {
                primary: getComputedStyle(document.documentElement).getPropertyValue('--color-primary').trim(),
                deep: getComputedStyle(document.documentElement).getPropertyValue('--color-primary-deep').trim(),
                accent: getComputedStyle(document.documentElement).getPropertyValue('--color-accent').trim(),
                success: getComputedStyle(document.documentElement).getPropertyValue('--color-success').trim(),
                warning: getComputedStyle(document.documentElement).getPropertyValue('--color-warning').trim(),
                danger: getComputedStyle(document.documentElement).getPropertyValue('--color-danger').trim(),
                muted: getComputedStyle(document.documentElement).getPropertyValue('--color-muted').trim()
            };
            Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
            Chart.defaults.color = colors.muted;

            document.getElementById('periodFilter').addEventListener('submit', event => {
                event.preventDefault();
                loadDashboard();
            });

            async function loadDashboard() {
                const params = new URLSearchParams({ year: yearFilter.value });
                if (isInternal) {
                    if (Number(startMonthFilter.value) > Number(endMonthFilter.value)) {
                        errorState.textContent = 'Bulan awal harus sama dengan atau sebelum bulan akhir.';
                        errorState.classList.remove('hidden');
                        return;
                    }
                    params.set('start_month', startMonthFilter.value);
                    params.set('end_month', endMonthFilter.value);
                } else if (monthFilter.value) {
                    params.set('month', monthFilter.value);
                }
                loadingState.classList.remove('hidden');
                errorState.classList.add('hidden');
                Object.values(charts).forEach(chart => chart.destroy());

                try {
                    const response = await fetch(`${dataUrl}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!response.ok) throw new Error('Data visualisasi gagal dimuat. Silakan coba kembali.');
                    const data = await response.json();
                    renderDashboard(data);
                } catch (error) {
                    errorState.textContent = error.message || 'Terjadi kesalahan saat memuat data visualisasi.';
                    errorState.classList.remove('hidden');
                } finally {
                    loadingState.classList.add('hidden');
                }
            }

            function metric(name, value) {
                const element = document.querySelector(`[data-metric="${name}"]`);
                if (element) element.textContent = value;
            }

            function table(container, headers, rows) {
                const wrapper = container.querySelector('.table-wrap');
                const tableElement = document.createElement('table');
                tableElement.className = 'min-w-full text-left text-xs';
                const thead = document.createElement('thead');
                const headerRow = document.createElement('tr');
                headers.forEach(label => {
                    const th = document.createElement('th');
                    th.className = 'px-3 py-2 font-semibold text-[var(--color-text)]';
                    th.textContent = label;
                    headerRow.appendChild(th);
                });
                thead.appendChild(headerRow);
                const tbody = document.createElement('tbody');
                rows.forEach(row => {
                    const tr = document.createElement('tr');
                    tr.className = 'border-t border-slate-200';
                    row.forEach(value => {
                        const td = document.createElement('td');
                        td.className = 'px-3 py-2 text-[var(--color-muted)]';
                        td.textContent = value === null || value === undefined ? '—' : String(value);
                        tr.appendChild(td);
                    });
                    tbody.appendChild(tr);
                });
                tableElement.append(thead, tbody);
                wrapper.replaceChildren(tableElement);
            }

            function draw(key, type, labels, datasets, options = {}) {
                const panel = document.querySelector(`[data-chart-panel="${key}"]`);
                const canvas = panel.querySelector('canvas');
                const skeleton = panel.querySelector('.chart-skeleton');
                const empty = panel.querySelector('.chart-empty');
                skeleton.classList.add('hidden');
                if (options.empty) {
                    canvas.classList.add('hidden');
                    empty.classList.remove('hidden');
                    return;
                }
                canvas.classList.remove('hidden');
                empty.classList.add('hidden');
                charts[key] = new Chart(canvas, {
                    type,
                    data: { labels, datasets },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        indexAxis: options.indexAxis || 'x',
                        plugins: {
                            legend: { display: options.legend || false },
                            tooltip: { callbacks: options.tooltip || {} }
                        },
                        scales: options.scales || undefined
                    }
                });
            }

            function renderDashboard(data) {
                metric('total', data.cards.total.toLocaleString('id-ID'));
                metric('completed', data.cards.completed.toLocaleString('id-ID'));
                metric('completed_percent', `${data.cards.completed_percent}%`);
                metric('avg_resolution_days', data.cards.avg_resolution_days === null ? '—' : data.cards.avg_resolution_days);
                metric('ikm', data.cards.ikm === null ? '—' : Number(data.cards.ikm).toFixed(2));
                metric('quality', data.cards.quality ? `${data.cards.quality.code} — ${data.cards.quality.label}` : 'Belum ada mutu');
                metric('respondents', data.cards.respondent_count.toLocaleString('id-ID'));
                if (isInternal) {
                    document.getElementById('periodLabel').textContent = `Periode: ${startMonthFilter.options[startMonthFilter.selectedIndex].text}–${endMonthFilter.options[endMonthFilter.selectedIndex].text} ${yearFilter.value}`;
                } else {
                    document.getElementById('periodLabel').textContent = monthFilter.value
                        ? `Periode: ${monthFilter.options[monthFilter.selectedIndex].text} ${yearFilter.value}`
                        : `Periode: Januari–Desember ${yearFilter.value}`;
                }

                const monthly = data.monthly.values;
                const peakNote = data.monthly.peak_month
                    ? `Puncak pada ${data.monthly.peak_month} (${data.monthly.peak_count} pengaduan); selisih terhadap bulan sebelumnya: ${data.monthly.peak_change >= 0 ? '+' : ''}${data.monthly.peak_change}.`
                    : 'Belum ada pengaduan pada tahun ini.';
                document.querySelector('[data-note="monthly"]').textContent = peakNote;
                draw('monthly', 'bar', data.monthly.labels, [{
                    label: 'Jumlah pengaduan',
                    data: monthly,
                    backgroundColor: colors.primary,
                    borderRadius: 5
                }], { empty: monthly.every(value => value === 0) });
                table(document.querySelector('[data-chart-panel="monthly"]'), ['Bulan', 'Jumlah'], data.monthly.labels.map((label, index) => [label, monthly[index]]));

                const categories = data.categories.items;
                draw('categories', 'bar', categories.map(item => item.label), [{
                    label: 'Pengaduan',
                    data: categories.map(item => item.count),
                    backgroundColor: colors.primary,
                    borderRadius: 4
                }], {
                    indexAxis: 'y',
                    empty: categories.length === 0,
                    tooltip: { label: context => `${context.raw} pengaduan (${categories[context.dataIndex].percent}%)` },
                    scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
                });
                table(document.querySelector('[data-chart-panel="categories"]'), ['Kategori', 'Jumlah', 'Persentase'], categories.map(item => [item.label, item.count, `${item.percent}%`]));

                const statusTotal = data.status.values.reduce((sum, value) => sum + value, 0);
                draw('status', 'doughnut', data.status.labels, [{
                    data: data.status.values,
                    backgroundColor: [colors.muted, colors.accent, colors.success],
                    borderWidth: 0
                }], { empty: statusTotal === 0, legend: true });
                document.querySelector('[data-note="rejected"]').textContent = `${data.status.rejected_count} pengaduan ditolak/tidak dapat ditindaklanjuti.`;
                table(document.querySelector('[data-chart-panel="status"]'), ['Kelompok status', 'Jumlah'], data.status.labels.map((label, index) => [label, data.status.values[index]]).concat([['Ditolak', data.status.rejected_count]]));

                const hasResolution = data.resolution.values.some(value => value !== null);
                draw('resolution', 'line', data.resolution.labels, [
                    {
                        label: 'Rata-rata hari kerja',
                        data: data.resolution.values,
                        borderColor: colors.primary,
                        backgroundColor: colors.primary,
                        spanGaps: false,
                        tension: 0.25
                    },
                    {
                        label: `Target SLA (${data.resolution.target_days} hari kerja)`,
                        data: data.resolution.labels.map(() => data.resolution.target_days),
                        borderColor: colors.danger,
                        borderDash: [6, 5],
                        pointRadius: 0
                    }
                ], { empty: !hasResolution, legend: true });
                const onTimeNote = data.resolution.on_time_percent === null
                    ? 'Persentase penyelesaian tepat waktu belum tersedia.'
                    : `${data.resolution.on_time_percent}% pengaduan selesai tepat waktu.`;
                document.querySelector('[data-note="on-time"]').textContent = onTimeNote;
                table(document.querySelector('[data-chart-panel="resolution"]'), ['Bulan', 'Rata-rata hari kerja', 'Target SLA'], data.resolution.labels.map((label, index) => [label, data.resolution.values[index], data.resolution.target_days]));

                document.querySelector('[data-skm="ikm"]').textContent = data.skm.ikm === null ? '—' : Number(data.skm.ikm).toFixed(2);
                document.querySelector('[data-skm="quality"]').textContent = data.skm.quality ? `${data.skm.quality.code} — ${data.skm.quality.label}` : 'Belum ada mutu';
                document.querySelector('[data-skm="respondents"]').textContent = data.skm.respondent_count.toLocaleString('id-ID');
                const elements = Object.values(data.skm.elements);
                draw('skm', 'bar', elements.map(item => item.label), [{
                    label: 'Rata-rata nilai (skala 1–4)',
                    data: elements.map(item => item.average),
                    backgroundColor: colors.accent,
                    borderRadius: 4
                }], {
                    indexAxis: 'y',
                    empty: data.skm.respondent_count === 0,
                    scales: { x: { min: 0, max: 4, ticks: { stepSize: 1 } } }
                });
                table(document.querySelector('[data-chart-panel="skm"]'), ['Unsur SKM', 'Rata-rata (1–4)', 'Jawaban'], elements.map(item => [item.label, item.average, item.responses]));

                const services = data.services.items;
                draw('services', 'bar', services.map(item => item.label), [{
                    label: 'Pengaduan',
                    data: services.map(item => item.count),
                    backgroundColor: colors.primary,
                    borderRadius: 4
                }], {
                    indexAxis: 'y',
                    empty: services.length === 0,
                    tooltip: { label: context => {
                        const service = services[context.dataIndex];
                        const categories = service.top_categories.map(category => `${category.label} (${category.count})`).join(', ') || 'Belum ada kategori';
                        return `${context.raw} pengaduan (${service.percent}%). Masalah terbanyak: ${categories}`;
                    } },
                    scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
                });
                table(document.querySelector('[data-chart-panel="services"]'), ['Jenis layanan', 'Jumlah', 'Persentase', 'Dua kategori terbanyak'], services.map(item => [
                    item.label,
                    item.count,
                    `${item.percent}%`,
                    item.top_categories.map(category => `${category.label} (${category.count})`).join('; ') || '—'
                ]));
            }

            loadDashboard();
        });
    </script>
@endsection
