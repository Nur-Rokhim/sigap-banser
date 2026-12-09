<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'anggota';

    public const DIKLAT_OPTIONS = [
        'Belum Diklat',
        'Diklatsar',
        'Susbalan',
        'Suspim',
        'Kursus Satsus',
    ];

    public const SATSUS_OPTIONS = [
        'Reguler',
        'PROVOST',
        'PROTOKOLER',
        'BAGANA',
        'BASADA',
        'BALANTAS',
        'BARITIM',
        'BALAKAR',
    ];

    public const GOLONGAN_DARAH_OPTIONS = ['A', 'B', 'AB', 'O'];

    public const STATUS_OPTIONS = ['Aktif', 'Kaderisasi', 'Nonaktif'];

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nia',
        'nik',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'no_hp',
        'golongan_darah',
        'pendidikan',
        'pekerjaan',
        'foto',
        'jabatan',
        'satuan_id',
        'satsus',
        'status_keanggotaan',
        'diklat_terakhir',
        'tahun_diklat',
        'pangkat',
        'dokumen_pendukung',
    ];

    /**
     * Atribut casting tipe data.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'satuan_id'     => 'integer',
        'tanggal_lahir' => 'date',
    ];

    /**
     * Relasi ke satuan tempat anggota bertugas.
     */
    public function satuan(): BelongsTo
    {
        return $this->belongsTo(Satuan::class, 'satuan_id');
    }

    /**
     * Relasi ke penugasan yang diterima oleh anggota.
     */
    public function penerimaTugas(): HasMany
    {
        return $this->hasMany(PenerimaTugas::class, 'anggota_id');
    }
}
