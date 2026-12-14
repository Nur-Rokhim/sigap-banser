<?php

namespace App\Services;

use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Layanan Integrasi & Notifikasi WhatsApp SIGAP BANSER.
 * Mendukung tautan berbagi instan (wa.me) serta pengiriman otomatis
 * via HTTP API Gateway (Fonnte / Wablas / Gateway kompatibel).
 */
class WhatsAppService
{
    /**
     * Normalisasi nomor HP Indonesia ke format internasional 628xxx.
     */
    public static function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    /**
     * Buat URL wa.me untuk berbagi pesan instan lewat WhatsApp.
     */
    public static function buildShareUrl(string $message, ?string $phone = null): string
    {
        $normalized = self::normalizePhone($phone);
        $encoded = urlencode($message);

        if ($normalized !== '') {
            return "https://wa.me/{$normalized}?text={$encoded}";
        }

        return "https://wa.me/?text={$encoded}";
    }

    /**
     * Format pesan ringkasan Surat Masuk / Disposisi untuk WhatsApp.
     */
    public static function formatSuratMasukMessage(SuratMasuk $surat): string
    {
        $tgl = $surat->tgl_diterima ? \Carbon\Carbon::parse($surat->tgl_diterima)->translatedFormat('d M Y') : '-';
        $url = route('surat-masuk.show', $surat->id);

        return "*[SIGAP BANSER - INFO SURAT MASUK]*\n"
            . "No. Surat: {$surat->no_surat}\n"
            . "Dari: {$surat->dari}\n"
            . "Perihal: {$surat->perihal}\n"
            . "Diterima: {$tgl}\n"
            . "Status: " . strtoupper($surat->status ?? 'baru') . "\n\n"
            . "Lihat detail & disposisi:\n{$url}";
    }

    /**
     * Format pesan ringkasan Surat Keluar / SK beserta link QR Verifikasi.
     */
    public static function formatSuratKeluarMessage(SuratKeluar $surat): string
    {
        $nomor = $surat->nomor_surat ?: 'DRAF (Belum Bernomor)';
        $jenis = $surat->jenis->nama ?? 'Surat Keluar';
        $perihal = $surat->detailSk->tentang ?? $surat->perihal;
        $pesan = "*[SIGAP BANSER - {$jenis}]*\n"
            . "Nomor: {$nomor}\n"
            . "Perihal: {$perihal}\n";

        if (!empty($surat->tujuan)) {
            $pesan .= "Tujuan: {$surat->tujuan}\n";
        }

        $pesan .= "Status: " . strtoupper($surat->status ?? 'draf') . "\n";

        if (!empty($surat->kode_verifikasi)) {
            $pesan .= "\nVerifikasi Keaslian Digital:\n" . route('verifikasi.surat', $surat->kode_verifikasi);
        }

        return $pesan;
    }

    /**
     * Kirim pesan WhatsApp otomatis jika gateway diaktifkan di .env.
     */
    public function sendMessage(string $phone, string $message): bool
    {
        $enabled = filter_var(env('WA_ENABLED', false), FILTER_VALIDATE_BOOLEAN);
        $gatewayUrl = (string) env('WA_GATEWAY_URL', '');
        $token = (string) env('WA_GATEWAY_TOKEN', '');
        $target = self::normalizePhone($phone);

        if (!$enabled || $gatewayUrl === '' || $target === '') {
            return false;
        }

        try {
            $response = Http::timeout(8)
                ->withHeaders(['Authorization' => $token])
                ->post($gatewayUrl, [
                    'target'  => $target,
                    'message' => $message,
                ]);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim notifikasi WA: ' . $e->getMessage());
            return false;
        }
    }
}
