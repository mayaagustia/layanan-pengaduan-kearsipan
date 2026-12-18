@component('mail::message')
# Pengaduan Anda telah selesai

Terima kasih, {{ $pengaduan->reporter_name }}.

Pengaduan Anda dengan nomor tiket **{{ $pengaduan->ticket_number }}** telah selesai ditangani.

Kami mohon kesediaan Anda untuk mengisi survei kepuasan dengan menekan tombol berikut.

@component('mail::button', ['url' => $surveyUrl])
Isi Survei Kepuasan
@endcomponent

Semoga layanan ini bermanfaat bagi Anda.

{{ config('app.name') }}
@endcomponent
