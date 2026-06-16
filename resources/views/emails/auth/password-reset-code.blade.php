<x-mail::message>
# Kode Reset Password Tukang.in

Gunakan kode berikut untuk mereset password akunmu:

## {{ $code }}

Kode ini berlaku selama **15 menit**. Jangan bagikan kode ini ke siapa pun.

<x-mail::button :url="route('password.reset')">
Reset Password
</x-mail::button>

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
