<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class KabarGerakan extends Model
{
    use HasFactory;

    protected $table = 'kabar_gerakan';

    public const KATEGORI_OPTIONS = [
        'Kegiatan',
        'Pengamanan',
        'Kemanusiaan',
        'Kaderisasi',
        'Rapat & Koordinasi',
        'Pengumuman',
    ];

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'ringkasan',
        'isi',
        'lokasi',
        'tanggal_kegiatan',
        'foto_utama',
        'galeri_foto',
        'status',
        'unggulan',
        'user_id',
    ];

    protected $casts = [
        'galeri_foto'      => 'array',
        'tanggal_kegiatan' => 'date',
        'unggulan'         => 'boolean',
        'user_id'          => 'integer',
    ];

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Gabungkan foto utama dan seluruh foto galeri menjadi daftar path unik.
     *
     * @return array<int, string>
     */
    public function semuaFoto(): array
    {
        $fotos = [];
        if (!empty($this->foto_utama)) {
            $fotos[] = $this->foto_utama;
        }
        if (is_array($this->galeri_foto)) {
            foreach ($this->galeri_foto as $f) {
                if (!empty($f) && !in_array($f, $fotos, true)) {
                    $fotos[] = $f;
                }
            }
        }
        return $fotos;
    }

    /**
     * Hasilkan slug unik berdasarkan judul.
     */
    public static function generateUniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul) ?: 'kabar-gerakan';
        $slug = $base;
        $counter = 2;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
