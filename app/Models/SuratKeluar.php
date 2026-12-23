<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SuratKeluar extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'surat_keluar';

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'jenis_surat_id',
        'surat_masuk_id',
        'no_urut',
        'bulan',
        'tahun',
        'nomor_surat',
        'kode_verifikasi',
        'tujuan',
        'lampiran',
        'isi_lampiran',
        'perihal',
        'tgl_surat',
        'status',
        'file_pdf',
        'dibuat_oleh',
        'disetujui_oleh',
        'disetujui_pada',
    ];

    /**
     * Atribut casting tipe data.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'jenis_surat_id' => 'integer',
        'surat_masuk_id' => 'integer',
        'no_urut' => 'integer',
        'bulan' => 'integer',
        'tahun' => 'integer',
        'tgl_surat' => 'date',
        'dibuat_oleh' => 'integer',
        'disetujui_oleh' => 'integer',
        'disetujui_pada' => 'datetime',
    ];

    /**
     * Hasilkan Data URI SVG QR Code untuk verifikasi keaslian surat.
     */
    public function qrDataUri(int $size = 84): ?string
    {
        if (empty($this->kode_verifikasi)) {
            return null;
        }

        $url = route('verifikasi.surat', $this->kode_verifikasi);
        $svg = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
            ->size($size)
            ->margin(0)
            ->generate($url);

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * Relasi ke pejabat yang menyetujui surat keluar.
     */
    public function penyetuju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    /**
     * Relasi ke surat masuk yang menjadi acuan dasar penerbitan surat keluar.
     */
    public function suratMasuk(): BelongsTo
    {
        return $this->belongsTo(SuratMasuk::class, 'surat_masuk_id');
    }

    /**
     * Alias relasi ke acuan surat masuk.
     */
    public function acuanSuratMasuk(): BelongsTo
    {
        return $this->belongsTo(SuratMasuk::class, 'surat_masuk_id');
    }

    /**
     * Relasi ke jenis surat.
     */
    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisSurat::class, 'jenis_surat_id');
    }

    /**
     * Alias relasi ke jenis surat.
     */
    public function jenisSurat(): BelongsTo
    {
        return $this->belongsTo(JenisSurat::class, 'jenis_surat_id');
    }

    /**
     * Relasi ke pembuat surat keluar.
     */
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    /**
     * Alias relasi ke pembuat surat keluar.
     */
    public function dibuatOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    /**
     * Alias relasi ke pengguna pembuat surat keluar.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    /**
     * Relasi one-to-one ke detail surat undangan.
     */
    public function detailUndangan(): HasOne
    {
        return $this->hasOne(DetailUndangan::class, 'surat_keluar_id');
    }

    /**
     * Relasi one-to-one ke detail surat perintah harian (SPH).
     */
    public function detailSph(): HasOne
    {
        return $this->hasOne(DetailSph::class, 'surat_keluar_id');
    }

    /**
     * Relasi one-to-one ke detail surat tugas / mandat.
     */
    public function detailTugas(): HasOne
    {
        return $this->hasOne(DetailTugas::class, 'surat_keluar_id');
    }

    /**
     * Relasi ke daftar personil penerima tugas.
     */
    public function penerimaTugas(): HasMany
    {
        return $this->hasMany(PenerimaTugas::class, 'surat_keluar_id');
    }

    /**
     * Relasi one-to-one ke detail surat keputusan (SK).
     */
    public function detailSk(): HasOne
    {
        return $this->hasOne(DetailSk::class, 'surat_keluar_id');
    }
}
