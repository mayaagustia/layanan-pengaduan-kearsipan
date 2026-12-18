@component('mail::message')
# Pengaduan Anda telah diterima

Terima kasih, {{ $pengaduan->reporter_name }}.

Pengaduan Anda dengan nomor tiket **{{ $pengaduan->ticket_number }}** telah diterima dan sedang menunggu verifikasi oleh petugas.

Silakan cek status pengaduan Anda melalui halaman status dengan nomor tiket dan email Anda.

@component('mail::panel')
Judul: {{ $pengaduan->title }}
@endcomponent

@component('mail::button', ['url' => route('cek-status')])
Cek Status Pengaduan
@endcomponent

Terima kasih atas kepercayaan Anda.

{{ config('app.name') }}
@endcomponent
