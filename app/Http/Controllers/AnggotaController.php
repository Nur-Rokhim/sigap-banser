<?php

namespace App\Http\Controllers;

use App\Exports\AnggotaExport;
use App\Exports\AnggotaTemplateExport;
use App\Imports\AnggotaImport;
use App\Models\Anggota;
use App\Models\LogAktivitas;
use App\Models\Satuan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Controller untuk mengelola data Anggota BANSER Satkorcab.
 * Mencakup registrasi biodata lengkap anggota, pencarian, detail,
 * unggah foto/dokumen, impor/ekspor Excel, update data, dan hapus data.
 */
class AnggotaController extends Controller
{
    /**
     * Tampilkan daftar anggota dengan pencarian, filter, dan paginasi.
     */
    public function index(Request $request)
    {
        $query = Anggota::with('satuan');

        $search = $request->input('search', $request->input('q'));
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nia', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%")
                  ->orWhere('satsus', 'like', "%{$search}%");
            });
        }

        if ($request->filled('satuan_id')) {
            $query->where('satuan_id', $request->input('satuan_id'));
        }

        if ($request->filled('diklat_terakhir')) {
            $query->where('diklat_terakhir', $request->input('diklat_terakhir'));
        }

        if ($request->filled('status_keanggotaan')) {
            $query->where('status_keanggotaan', $request->input('status_keanggotaan'));
        }

        $anggota = $query->orderBy('nama', 'asc')
            ->paginate(20)
            ->withQueryString();

        $satuanList = Satuan::orderBy('nama')->get();

        return view('anggota.index', [
            'anggota'    => $anggota,
            'satuanList' => $satuanList,
        ]);
    }

    /**
     * Tampilkan formulir tambah anggota baru.
     */
    public function create()
    {
        $satuanList = Satuan::orderBy('nama')->get();
        return view('anggota.create', ['satuanList' => $satuanList]);
    }

    /**
     * Simpan data anggota baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $this->validateAnggota($request);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('anggota/foto', 'public');
        }

        if ($request->hasFile('dokumen_pendukung')) {
            $validated['dokumen_pendukung'] = $request->file('dokumen_pendukung')->store('anggota/dokumen', 'public');
        }

        $anggota = Anggota::create($validated);

        LogAktivitas::create([
            'user_id' => Auth::id() ?? 1,
            'aksi'    => "Mendaftarkan anggota baru: {$anggota->nama} (NIA: {$anggota->nia})",
            'waktu'   => Carbon::now(),
        ]);

        return redirect()->route('anggota.index')
            ->with('success', "Anggota {$anggota->nama} berhasil ditambahkan.");
    }

    /**
     * Tampilkan detail biodata lengkap seorang anggota.
     */
    public function show($id)
    {
        $anggota = Anggota::with(['satuan', 'penerimaTugas.suratKeluar'])->findOrFail($id);
        return view('anggota.show', ['anggota' => $anggota]);
    }

    /**
     * Tampilkan formulir edit data anggota.
     */
    public function edit($id)
    {
        $anggota    = Anggota::findOrFail($id);
        $satuanList = Satuan::orderBy('nama')->get();
        return view('anggota.edit', [
            'anggota'    => $anggota,
            'satuanList' => $satuanList,
        ]);
    }

    /**
     * Perbarui data anggota di database.
     */
    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);
        $validated = $this->validateAnggota($request, (int) $id);

        if ($request->hasFile('foto')) {
            if ($anggota->foto) {
                Storage::disk('public')->delete($anggota->foto);
            }
            $validated['foto'] = $request->file('foto')->store('anggota/foto', 'public');
        }

        if ($request->hasFile('dokumen_pendukung')) {
            if ($anggota->dokumen_pendukung) {
                Storage::disk('public')->delete($anggota->dokumen_pendukung);
            }
            $validated['dokumen_pendukung'] = $request->file('dokumen_pendukung')->store('anggota/dokumen', 'public');
        }

        $anggota->update($validated);

        LogAktivitas::create([
            'user_id' => Auth::id() ?? 1,
            'aksi'    => "Memperbarui data anggota: {$anggota->nama} (NIA: {$anggota->nia})",
            'waktu'   => Carbon::now(),
        ]);

        return redirect()->route('anggota.show', $anggota->id)
            ->with('success', "Data anggota {$anggota->nama} berhasil diperbarui.");
    }

    /**
     * Hapus data anggota dari database beserta berkas lampirannya.
     */
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);
        $nama    = $anggota->nama;
        $nia     = $anggota->nia;

        if ($anggota->penerimaTugas()->exists()) {
            return redirect()->back()
                ->with('error', "Anggota {$nama} tidak dapat dihapus karena memiliki data penugasan (Surat Tugas) yang terkait. Hapus data penugasan terlebih dahulu.");
        }

        if ($anggota->foto) {
            Storage::disk('public')->delete($anggota->foto);
        }
        if ($anggota->dokumen_pendukung) {
            Storage::disk('public')->delete($anggota->dokumen_pendukung);
        }

        $anggota->delete();

        LogAktivitas::create([
            'user_id' => Auth::id() ?? 1,
            'aksi'    => "Menghapus data anggota: {$nama} (NIA: {$nia})",
            'waktu'   => Carbon::now(),
        ]);

        return redirect()->route('anggota.index')
            ->with('success', "Data anggota {$nama} berhasil dihapus.");
    }

    /**
     * Ekspor daftar anggota ke file Excel (.xlsx) sesuai filter aktif.
     */
    public function export(Request $request)
    {
        $filename = 'data-anggota-banser-' . date('Ymd-His') . '.xlsx';

        return Excel::download(
            new AnggotaExport(
                search: $request->input('search'),
                satuanId: $request->input('satuan_id'),
                diklat: $request->input('diklat_terakhir'),
                status: $request->input('status_keanggotaan'),
            ),
            $filename
        );
    }

    /**
     * Unduh template Excel untuk impor massal data anggota.
     */
    public function template()
    {
        return Excel::download(new AnggotaTemplateExport(), 'template-impor-anggota-banser.xlsx');
    }

    /**
     * Impor data anggota secara massal dari file Excel/CSV.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file_excel.required' => 'Pilih file Excel/CSV terlebih dahulu.',
            'file_excel.mimes'    => 'Format file harus berupa .xlsx, .xls, atau .csv.',
            'file_excel.max'      => 'Ukuran file maksimal 5 MB.',
        ]);

        $import = new AnggotaImport();
        Excel::import($import, $request->file('file_excel'));

        LogAktivitas::create([
            'user_id' => Auth::id() ?? 1,
            'aksi'    => "Impor Excel data anggota: {$import->imported} baru, {$import->updated} diperbarui.",
            'waktu'   => Carbon::now(),
        ]);

        return redirect()->route('anggota.index')
            ->with('success', "Impor selesai: {$import->imported} anggota baru ditambahkan, {$import->updated} anggota diperbarui.");
    }

    /**
     * Endpoint API: Daftar anggota untuk select2 / autocomplete
     * (digunakan oleh form Surat Tugas dan SPH).
     */
    public function apiList(Request $request)
    {
        $search = $request->input('q', '');
        $anggota = Anggota::with('satuan')
            ->when(!empty($search), function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nia', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%");
            })
            ->orderBy('nama')
            ->limit(50)
            ->get()
            ->map(function ($a) {
                return [
                    'id'      => $a->id,
                    'text'    => $a->nama . ($a->nia ? " ({$a->nia})" : ''),
                    'jabatan' => $a->jabatan ?? '-',
                    'satuan'  => $a->satuan?->nama ?? '-',
                ];
            });

        return response()->json(['results' => $anggota]);
    }

    /**
     * Validasi bersama untuk tambah dan ubah data anggota.
     */
    private function validateAnggota(Request $request, ?int $ignoreId = null): array
    {
        $niaRule = 'nullable|string|max:30|unique:anggota,nia' . ($ignoreId ? ',' . $ignoreId : '');

        return $request->validate([
            'nia'                => $niaRule,
            'nik'                => 'nullable|string|max:20',
            'nama'               => 'required|string|max:100',
            'tempat_lahir'       => 'nullable|string|max:100',
            'tanggal_lahir'      => 'nullable|date',
            'jenis_kelamin'      => 'nullable|in:L,P',
            'alamat'             => 'nullable|string|max:1000',
            'no_hp'              => 'nullable|string|max:25',
            'golongan_darah'     => 'nullable|in:A,B,AB,O',
            'pendidikan'         => 'nullable|string|max:50',
            'pekerjaan'          => 'nullable|string|max:100',
            'jabatan'            => 'nullable|string|max:100',
            'satuan_id'          => 'nullable|exists:satuan,id',
            'satsus'             => 'nullable|string|max:60',
            'status_keanggotaan' => 'nullable|string|max:30',
            'diklat_terakhir'    => 'nullable|string|max:60',
            'tahun_diklat'       => 'nullable|string|max:10',
            'pangkat'            => 'nullable|string|max:60',
            'foto'               => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'dokumen_pendukung'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'nia.unique'              => 'Nomor Induk Anggota (NIA) sudah terdaftar pada anggota lain.',
            'nama.required'           => 'Nama lengkap anggota wajib diisi.',
            'foto.image'              => 'File foto harus berupa gambar (JPG, PNG, WEBP).',
            'foto.max'                => 'Ukuran foto maksimal 2 MB.',
            'dokumen_pendukung.mimes' => 'Dokumen pendukung harus berformat PDF, JPG, atau PNG.',
            'dokumen_pendukung.max'   => 'Ukuran dokumen pendukung maksimal 5 MB.',
        ]);
    }
}
