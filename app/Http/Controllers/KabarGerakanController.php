<?php

namespace App\Http\Controllers;

use App\Models\KabarGerakan;
use App\Models\LogAktivitas;
use App\Models\Profil;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Controller Kabar Gerakan (Berita & Dokumentasi Kegiatan Kebanseran Satkorcab Kab. Blitar).
 * Pengelola: Superadmin, Kasatkorcab, Kasetma, dan Adminpers.
 */
class KabarGerakanController extends Controller
{
    public const ALLOWED_ROLES = [
        'super_admin',
        'kasatkorcab',
        'kasetma',
        'adminpers',
        'admin_adminpers',
        'admin',
    ];

    /**
     * Daftar Kabar Gerakan untuk pengelola internal.
     */
    public function index(Request $request)
    {
        $query = KabarGerakan::with('penulis')
            ->orderByDesc('unggulan')
            ->orderByDesc('tanggal_kegiatan')
            ->orderByDesc('id');

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('ringkasan', 'like', "%{$q}%")
                    ->orWhere('lokasi', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $kabarList = $query->paginate(12)->withQueryString();

        return view('kabar-gerakan.index', compact('kabarList'));
    }

    /**
     * Formulir tambah Kabar Gerakan baru.
     */
    public function create()
    {
        return view('kabar-gerakan.create');
    }

    /**
     * Simpan Kabar Gerakan beserta foto utama dan galeri foto kegiatan.
     */
    public function store(Request $request)
    {
        $validated = $this->validateKabar($request);

        $fotoUtama = null;
        if ($request->hasFile('foto_utama')) {
            $fotoUtama = $request->file('foto_utama')->store('kabar-gerakan', 'public');
        }

        $galeri = [];
        if ($request->hasFile('galeri_foto')) {
            foreach ($request->file('galeri_foto') as $file) {
                if ($file && $file->isValid()) {
                    $galeri[] = $file->store('kabar-gerakan/galeri', 'public');
                }
            }
        }

        $kabar = KabarGerakan::create([
            'judul'            => $validated['judul'],
            'slug'             => KabarGerakan::generateUniqueSlug($validated['judul']),
            'kategori'         => $validated['kategori'],
            'ringkasan'        => ($validated['ringkasan'] ?? null) ?: Str::limit(strip_tags($validated['isi']), 180),
            'isi'              => $validated['isi'],
            'lokasi'           => $validated['lokasi'] ?? null,
            'tanggal_kegiatan' => $validated['tanggal_kegiatan'] ?? Carbon::today()->toDateString(),
            'foto_utama'       => $fotoUtama,
            'galeri_foto'      => $galeri,
            'status'           => $validated['status'],
            'unggulan'         => $request->boolean('unggulan'),
            'user_id'          => Auth::id(),
        ]);

        LogAktivitas::create([
            'user_id' => Auth::id() ?? 1,
            'aksi'    => "Menerbitkan Kabar Gerakan: {$kabar->judul}",
            'waktu'   => Carbon::now(),
        ]);

        return redirect()->route('kabar-gerakan.index')
            ->with('success', "Kabar Gerakan \"{$kabar->judul}\" berhasil disimpan.");
    }

    /**
     * Formulir edit Kabar Gerakan.
     */
    public function edit($id)
    {
        $kabar = KabarGerakan::findOrFail($id);
        return view('kabar-gerakan.edit', compact('kabar'));
    }

    /**
     * Perbarui Kabar Gerakan beserta foto & galeri.
     */
    public function update(Request $request, $id)
    {
        $kabar = KabarGerakan::findOrFail($id);
        $validated = $this->validateKabar($request);

        $fotoUtama = $kabar->foto_utama;
        if ($request->hasFile('foto_utama')) {
            if ($fotoUtama) {
                Storage::disk('public')->delete($fotoUtama);
            }
            $fotoUtama = $request->file('foto_utama')->store('kabar-gerakan', 'public');
        }

        $galeri = is_array($kabar->galeri_foto) ? $kabar->galeri_foto : [];
        $hapusGaleri = (array) $request->input('hapus_galeri', []);
        if (!empty($hapusGaleri)) {
            $galeri = array_values(array_filter($galeri, function ($path) use ($hapusGaleri) {
                if (in_array($path, $hapusGaleri, true)) {
                    Storage::disk('public')->delete($path);
                    return false;
                }
                return true;
            }));
        }

        if ($request->hasFile('galeri_foto')) {
            foreach ($request->file('galeri_foto') as $file) {
                if ($file && $file->isValid()) {
                    $galeri[] = $file->store('kabar-gerakan/galeri', 'public');
                }
            }
        }

        $kabar->update([
            'judul'            => $validated['judul'],
            'slug'             => KabarGerakan::generateUniqueSlug($validated['judul'], $kabar->id),
            'kategori'         => $validated['kategori'],
            'ringkasan'        => ($validated['ringkasan'] ?? null) ?: Str::limit(strip_tags($validated['isi']), 180),
            'isi'              => $validated['isi'],
            'lokasi'           => $validated['lokasi'] ?? null,
            'tanggal_kegiatan' => $validated['tanggal_kegiatan'] ?? $kabar->tanggal_kegiatan,
            'foto_utama'       => $fotoUtama,
            'galeri_foto'      => $galeri,
            'status'           => $validated['status'],
            'unggulan'         => $request->boolean('unggulan'),
        ]);

        LogAktivitas::create([
            'user_id' => Auth::id() ?? 1,
            'aksi'    => "Memperbarui Kabar Gerakan: {$kabar->judul}",
            'waktu'   => Carbon::now(),
        ]);

        return redirect()->route('kabar-gerakan.index')
            ->with('success', "Kabar Gerakan \"{$kabar->judul}\" berhasil diperbarui.");
    }

    /**
     * Hapus Kabar Gerakan beserta seluruh foto terkait.
     */
    public function destroy($id)
    {
        $kabar = KabarGerakan::findOrFail($id);
        $judul = $kabar->judul;

        foreach ($kabar->semuaFoto() as $foto) {
            Storage::disk('public')->delete($foto);
        }

        $kabar->delete();

        LogAktivitas::create([
            'user_id' => Auth::id() ?? 1,
            'aksi'    => "Menghapus Kabar Gerakan: {$judul}",
            'waktu'   => Carbon::now(),
        ]);

        return redirect()->route('kabar-gerakan.index')
            ->with('success', "Kabar Gerakan \"{$judul}\" berhasil dihapus.");
    }

    /**
     * Halaman baca detail Kabar Gerakan publik (dari Landing Page).
     */
    public function publikShow(string $slug)
    {
        $kabar = KabarGerakan::with('penulis')
            ->where('slug', $slug)
            ->where('status', 'terbit')
            ->firstOrFail();

        $beritaLain = KabarGerakan::where('status', 'terbit')
            ->where('id', '!=', $kabar->id)
            ->orderByDesc('tanggal_kegiatan')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $profil = Profil::first();

        return view('kabar-gerakan.publik-show', compact('kabar', 'beritaLain', 'profil'));
    }

    private function validateKabar(Request $request): array
    {
        return $request->validate([
            'judul'            => 'required|string|max:200',
            'kategori'         => 'required|string|max:60',
            'ringkasan'        => 'nullable|string|max:400',
            'isi'              => 'required|string',
            'lokasi'           => 'nullable|string|max:150',
            'tanggal_kegiatan' => 'nullable|date',
            'status'           => 'required|in:terbit,draf',
            'foto_utama'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'galeri_foto'      => 'nullable|array|max:12',
            'galeri_foto.*'    => 'image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'judul.required'       => 'Judul berita / kabar kegiatan wajib diisi.',
            'isi.required'         => 'Isi berita kegiatan wajib diisi.',
            'foto_utama.image'     => 'Foto utama harus berupa gambar (JPG, PNG, WEBP).',
            'foto_utama.max'       => 'Ukuran foto utama maksimal 4 MB.',
            'galeri_foto.*.image'  => 'Setiap foto galeri harus berupa gambar (JPG, PNG, WEBP).',
            'galeri_foto.*.max'    => 'Ukuran setiap foto galeri maksimal 4 MB.',
        ]);
    }
}
