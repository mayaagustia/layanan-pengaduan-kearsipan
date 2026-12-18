@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
            <section class="panel p-6 sm:p-8">
                <div class="mb-6">
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--color-primary)]">Pengaduan</p>
                    <h1 class="mt-2 text-3xl font-semibold text-[var(--color-primary-deep)]">Sampaikan pengaduan Anda</h1>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="reporter_name" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Nama pelapor</label>
                            <input id="reporter_name" name="reporter_name" value="{{ old('reporter_name') }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]/10" />
                        </div>
                        <div>
                            <label for="institution_name" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Nama instansi/asal</label>
                            <input id="institution_name" name="institution_name" value="{{ old('institution_name') }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]/10" />
                        </div>
                        <div>
                            <label for="institution_type" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Jenis instansi</label>
                            <select id="institution_type" name="institution_type" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]/10">
                                <option value="">Pilih</option>
                                @foreach (['OPD Provinsi','OPD Kab-Kota','Sekolah-Perguruan Tinggi','Ormas','Perusahaan','Lainnya'] as $type)
                                    <option value="{{ $type }}" {{ old('institution_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="reporter_position" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Jabatan</label>
                            <input id="reporter_position" name="reporter_position" value="{{ old('reporter_position') }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]/10" />
                        </div>
                        <div>
                            <label for="reporter_email" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Email</label>
                            <input id="reporter_email" type="email" name="reporter_email" value="{{ old('reporter_email') }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]/10" />
                        </div>
                        <div>
                            <label for="reporter_phone" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Nomor HP/WhatsApp</label>
                            <input id="reporter_phone" name="reporter_phone" value="{{ old('reporter_phone') }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]/10" />
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="jenis_layanan_id" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Jenis Layanan yang Dikeluhkan</label>
                            <select id="jenis_layanan_id" name="jenis_layanan_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]/10">
                                <option value="">Pilih layanan</option>
                                @foreach ($jenisLayanans as $jenisLayanan)
                                    <option value="{{ $jenisLayanan->id }}" {{ old('jenis_layanan_id') == $jenisLayanan->id ? 'selected' : '' }}>{{ $jenisLayanan->name }}</option>
                                @endforeach
                            </select>
                            <p class="mt-2 text-xs text-[var(--color-muted)]">Pilih layanan Dinas yang sedang Anda gunakan atau keluhkan.</p>
                        </div>
                        <div>
                            <label for="kategori_id" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Kategori Masalah</label>
                            <select id="kategori_id" name="kategori_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]/10">
                                <option value="">Pilih</option>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->name }}</option>
                                @endforeach
                            </select>
                            <p class="mt-2 text-xs text-[var(--color-muted)]">Pilih jenis masalah yang Anda alami pada layanan tersebut.</p>
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="incident_date" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Tanggal kejadian</label>
                            <input id="incident_date" type="date" name="incident_date" value="{{ old('incident_date') }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]/10" />
                        </div>
                    </div>

                    <div>
                        <label for="description" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Uraian</label>
                        <textarea id="description" name="description" rows="6" minlength="30" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]/10">{{ old('description') }}</textarea>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="location" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Lokasi kejadian (opsional)</label>
                            <input id="location" name="location" value="{{ old('location') }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]/10" />
                        </div>
                        <div>
                            <label for="lampiran" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Lampiran bukti (opsional)</label>
                            <input id="lampiran" type="file" name="lampiran[]" multiple accept=".jpg,.jpeg,.png,.pdf" class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-[var(--color-primary)] file:px-3 file:py-2 file:text-sm file:font-semibold file:text-white" />
                            <p class="mt-2 text-xs text-[var(--color-muted)]">Maksimal 3 berkas, masing-masing 2 MB, format JPG/PNG/PDF.</p>
                        </div>
                    </div>

                    <div class="hidden">
                        <label for="website">Website</label>
                        <input id="website" type="text" name="website" value="" tabindex="-1" autocomplete="off" />
                    </div>

                    <div class="flex items-start gap-3 rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <input id="agree" type="checkbox" name="agree" value="1" class="mt-1 h-4 w-4 rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]" required />
                        <label for="agree" class="text-sm leading-6 text-[var(--color-text)]">
                            Saya menyatakan bahwa data yang disampaikan benar dan dapat dipertanggungjawabkan.
                        </label>
                    </div>

                    <button type="submit" class="btn-primary mt-2 w-full justify-center sm:w-auto">Kirim Pengaduan</button>
                </form>
            </section>
    </div>
@endsection
