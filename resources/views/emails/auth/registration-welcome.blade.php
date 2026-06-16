<x-mail::message>
# Selamat datang di Tukang.in, {{ $user->name }}

Akun kamu berhasil terdaftar sebagai **{{ $user->readable_type }}**.

Sekarang kamu bisa:

- mencari tukang berdasarkan layanan, area, dan rating
- mengirim request dengan metode pembayaran yang sesuai
- memantau progres order dari dashboard Tukang.in

<x-mail::button :url="route('dashboard')">
Buka Dashboard
</x-mail::button>

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
