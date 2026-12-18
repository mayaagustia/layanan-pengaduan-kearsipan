@extends('layouts.admin')

@section('content')
    <div class="mx-auto max-w-2xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="panel p-6 sm:p-8">
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--color-primary)]">Administrasi</p>
            <h1 class="mt-2 text-2xl font-semibold text-[var(--color-primary-deep)]">Ubah Jenis Layanan</h1>

            @if ($errors->any())
                <div class="mt-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.jenis-layanan.update', $jenisLayanan) }}" class="mt-6 space-y-5">
                @csrf
                @method('PUT')
                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Nama layanan</label>
                    <input id="name" name="name" value="{{ old('name', $jenisLayanan->name) }}" required maxlength="255" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
                </div>
                <div>
                    <label for="urutan" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Urutan</label>
                    <input id="urutan" name="urutan" type="number" min="1" max="65535" value="{{ old('urutan', $jenisLayanan->urutan) }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
                </div>
                <label class="flex items-center gap-2 text-sm text-[var(--color-text)]">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $jenisLayanan->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]" />
                    Aktif
                </label>
                <p class="text-xs text-[var(--color-muted)]">Jenis layanan yang sudah dipakai pengaduan tidak dapat dihapus, tetapi dapat dinonaktifkan.</p>
                <div class="flex gap-3">
                    <button type="submit" class="btn-primary">Simpan perubahan</button>
                    <a href="{{ route('admin.jenis-layanan.index') }}" class="btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
