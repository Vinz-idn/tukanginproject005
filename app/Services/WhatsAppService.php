<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Kirim pesan WhatsApp ke nomor tujuan.
     * Ini adalah placeholder service. Anda bisa memasukkan integrasi
     * API pihak ke-3 seperti Fonnte, Wablas, atau Twilio di sini nanti.
     *
     * @param string $phoneNumber
     * @param string $message
     * @return bool
     */
    public function sendMessage(string $phoneNumber, string $message): bool
    {
        // TODO: Implementasikan HTTP request ke API WhatsApp di sini.
        // Contoh konfigurasi:
        // $apiKey = env('WHATSAPP_API_KEY');
        // $endpoint = env('WHATSAPP_API_URL');
        
        // Simulasi pengiriman:
        Log::info("Simulasi Kirim WA ke {$phoneNumber}: {$message}");
        
        return true; // Return true jika sukses
    }

    /**
     * Kirim OTP via WhatsApp
     */
    public function sendOtp(string $phoneNumber, string $otp): bool
    {
        $message = "Kode OTP Anda untuk Tukangin adalah: *{$otp}*. Jangan berikan kode ini kepada siapa pun. 🔒";
        return $this->sendMessage($phoneNumber, $message);
    }
}
