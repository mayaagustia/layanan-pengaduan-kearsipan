@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="panel p-6 sm:p-8">
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--color-primary)]">Survei Kepuasan Masyarakat</p>
            <h1 class="mt-3 text-3xl font-semibold text-[var(--color-primary-deep)]">Penilaian layanan yang Anda terima</h1>
            @if ($pengaduan)
                <p class="mt-3 text-sm text-[var(--color-muted)]">Nomor tiket: {{ $pengaduan->ticket_number }}</p>
            @endif
            <p class="mt-4 text-base leading-7 text-[var(--color-text)]">
                Mohon nilai pengalaman Anda untuk setiap unsur berikut. Jawaban Anda membantu kami meningkatkan mutu pelayanan.
            </p>

            @if (session('survey_message') || $message)
                <div class="mt-6 rounded-lg border border-[var(--color-primary)]/20 bg-[var(--color-background)] px-4 py-4 text-sm leading-6 text-[var(--color-text)]" role="status">
                    {{ session('survey_message', $message) }}
                    <a href="{{ route('home') }}" class="ml-1 font-semibold text-[var(--color-primary)] underline">Kembali ke beranda</a>
                </div>
            @elseif ($errors->any())
                <div class="mt-6 rounded-lg border border-[var(--color-danger)]/30 bg-[var(--color-danger)]/5 px-4 py-4 text-sm text-[var(--color-danger)]" role="alert">
                    <p class="font-semibold">Periksa kembali jawaban Anda:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @else
                @php
                    $questions = [
                        'persyaratan' => 'Bagaimana kemudahan persyaratan layanan yang Anda ajukan?',
                        'sistem_mekanisme_prosedur' => 'Bagaimana kemudahan prosedur dan alur layanan yang Anda jalani?',
                        'waktu_penyelesaian' => 'Bagaimana kesesuaian waktu penyelesaian layanan?',
                        'biaya_tarif' => 'Bagaimana kewajaran biaya atau tarif layanan?',
                        'produk_spesifikasi_layanan' => 'Bagaimana kesesuaian hasil layanan dengan yang Anda butuhkan?',
                        'kompetensi_pelaksana' => 'Bagaimana kemampuan petugas dalam memberikan layanan?',
                        'perilaku_pelaksana' => 'Bagaimana sikap dan keramahan petugas saat melayani?',
                        'penanganan_pengaduan' => 'Bagaimana penanganan pengaduan atau masukan yang Anda sampaikan?',
                        'sarana_prasarana' => 'Bagaimana kualitas sarana dan prasarana pendukung layanan?',
                    ];
                @endphp
                <form action="{{ route('survei.store', $pengaduan->survey_token) }}" method="POST" class="mt-8 space-y-7">
                    @csrf
                    @foreach (config('skm.elements') as $element => $label)
                        <fieldset class="rounded-xl border border-slate-200 p-4 sm:p-5">
                            <legend class="px-2 text-base font-semibold text-[var(--color-primary-deep)]">{{ $loop->iteration }}. {{ $label }}</legend>
                            <p class="mt-1 text-sm leading-6 text-[var(--color-muted)]">{{ $questions[$element] }}</p>
                            @if ($element === 'biaya_tarif')
                                <p class="mt-2 rounded-md bg-[var(--color-background)] px-3 py-2 text-xs text-[var(--color-text)]">Catatan: layanan Dinas Kearsipan ini tidak dipungut biaya.</p>
                            @endif
                            <div class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2">
                                @foreach (config('skm.scale') as $value => $scaleLabel)
                                    <label class="cursor-pointer">
                                        <input class="peer sr-only" type="radio" name="answers[{{ $element }}]" value="{{ $value }}" @checked((string) old("answers.{$element}") === (string) $value) required />
                                        <span class="flex min-h-12 items-center rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-[var(--color-text)] transition hover:border-[var(--color-primary)] peer-checked:border-[var(--color-primary)] peer-checked:bg-[var(--color-primary)]/10 peer-checked:font-semibold peer-checked:text-[var(--color-primary-deep)] peer-focus-visible:ring-2 peer-focus-visible:ring-[var(--color-primary)]">
                                            <span class="mr-3 flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-current text-sm">{{ $value }}</span>
                                            {{ $scaleLabel }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach

                    <div>
                        <label for="comment" class="mb-2 block text-sm font-medium text-[var(--color-text)]">Saran atau masukan (opsional)</label>
                        <textarea id="comment" name="comment" rows="4" maxlength="1000" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]/10">{{ old('comment') }}</textarea>
                    </div>

                    <button type="submit" class="btn-primary w-full justify-center sm:w-auto">Kirim jawaban survei</button>
                </form>
            @endif
        </div>
    </div>
@endsection
