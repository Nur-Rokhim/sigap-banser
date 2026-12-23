<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\KabarGerakan;
use App\Models\Profil;
use App\Models\Satuan;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Tampilkan Halaman Utama / Landing Page Publik SIGAP BANSER.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $profil = Profil::first();

        // Hitung statistik untuk showcase di landing page
        $totalSm = SuratMasuk::count();
        $totalSk = SuratKeluar::count();
        $totalAnggota = Anggota::count();
        $totalSatuan = Satuan::where('tingkat', 'Satkoryon')->count();
        if ($totalSatuan === 0) {
            $totalSatuan = 22; // 22 Kecamatan se-Kabupaten Blitar
        }

        $stats = [
            'total_surat_masuk'  => $totalSm,
            'total_surat_keluar' => $totalSk,
            'total_arsip'        => $totalSm + $totalSk,
            'total_anggota'      => $totalAnggota,
            'total_satuan'       => $totalSatuan,
        ];

        // Ambil Kabar Gerakan terbit beserta kumpulan foto kegiatan untuk carousel bergulir
        $kabarGerakan = KabarGerakan::with('penulis')
            ->where('status', 'terbit')
            ->orderByDesc('unggulan')
            ->orderByDesc('tanggal_kegiatan')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $galeriSlides = [];
        foreach ($kabarGerakan as $item) {
            foreach ($item->semuaFoto() as $fotoPath) {
                $galeriSlides[] = [
                    'url'      => asset('storage/' . $fotoPath),
                    'judul'    => $item->judul,
                    'kategori' => $item->kategori,
                    'lokasi'   => $item->lokasi,
                    'tanggal'  => $item->tanggal_kegiatan
                        ? $item->tanggal_kegiatan->translatedFormat('d F Y')
                        : $item->created_at?->translatedFormat('d F Y'),
                    'slug'     => $item->slug,
                ];
            }
        }

        return view('landing.index', compact('profil', 'stats', 'kabarGerakan', 'galeriSlides'));
    }
}
