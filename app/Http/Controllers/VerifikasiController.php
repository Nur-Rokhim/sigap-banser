<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use App\Models\SuratKeluar;

class VerifikasiController extends Controller
{
    /**
     * Verifikasi keaslian surat keluar / SK berdasarkan kode QR publik.
     */
    public function surat(string $kode)
    {
        $surat = SuratKeluar::with(['jenis', 'pembuat', 'penyetuju', 'detailSk'])
            ->where('kode_verifikasi', $kode)
            ->whereIn('status', ['disetujui', 'terkirim'])
            ->first();

        $profil = Profil::first();

        return view('verifikasi.surat', [
            'kode'   => $kode,
            'surat'  => $surat,
            'profil' => $profil,
        ]);
    }
}
