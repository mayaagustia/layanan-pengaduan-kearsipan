@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="panel p-8 text-center">
            <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full bg-[var(--color-success)]/10 text-2xl text-[var(--color-success)]">✓</div>
            <h1 class="text-3xl font-semibold text-[var(--color-primary-deep)]">Terima kasih atas masukan Anda</h1>
            <p class="mt-4 text-base leading-7 text-[var(--color-text)]">Jawaban Survei Kepuasan Masyarakat Anda telah tersimpan dan akan menjadi bahan peningkatan kualitas layanan kami.</p>
            <a href="{{ route('home') }}" class="btn-primary mt-8 inline-flex justify-center">Kembali ke beranda</a>
        </div>
    </div>
@endsection
