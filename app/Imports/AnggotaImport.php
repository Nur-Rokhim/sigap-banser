<?php

namespace App\Imports;

use App\Models\Anggota;
use App\Models\Satuan;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class AnggotaImport implements ToCollection, WithHeadingRow
{
    public int $imported = 0;
    public int $updated = 0;
    public int $skipped = 0;

    public function collection(Collection $rows): void
    {
        $satuanList = Satuan::all();

        foreach ($rows as $row) {
            $nama = trim((string) ($row['nama_lengkap'] ?? $row['nama'] ?? ''));
            if ($nama === '' || str_contains($nama, '(Contoh - Hapus Baris Ini)')) {
                $this->skipped++;
                continue;
            }

            $nia = trim((string) ($row['nia'] ?? ''));
            $nia = $nia !== '' ? $nia : null;

            $satuanNama = trim((string) ($row['satuan'] ?? ''));
            $satuanId = null;
            if ($satuanNama !== '') {
                $matched = $satuanList->first(function ($s) use ($satuanNama) {
                    return stripos($s->nama, $satuanNama) !== false || stripos($satuanNama, $s->nama) !== false;
                });
                $satuanId = $matched?->id;
            }

            $tglLahir = $this->parseDate($row['tanggal_lahir'] ?? null);
            $jkRaw = strtoupper(trim((string) ($row['jenis_kelamin'] ?? 'L')));
            $jk = in_array($jkRaw, ['L', 'P'], true) ? $jkRaw : (str_starts_with($jkRaw, 'P') ? 'P' : 'L');

            $payload = [
                'nia'                => $nia,
                'nik'                => $this->nullableTrim($row['nik'] ?? null),
                'nama'               => mb_substr($nama, 0, 100),
                'jenis_kelamin'      => $jk,
                'tempat_lahir'       => $this->nullableTrim($row['tempat_lahir'] ?? null),
                'tanggal_lahir'      => $tglLahir,
                'golongan_darah'     => $this->nullableTrim($row['golongan_darah'] ?? null),
                'no_hp'              => $this->nullableTrim($row['no_hp'] ?? null),
                'pendidikan'         => $this->nullableTrim($row['pendidikan'] ?? null),
                'pekerjaan'          => $this->nullableTrim($row['pekerjaan'] ?? null),
                'alamat'             => $this->nullableTrim($row['alamat'] ?? null),
                'satuan_id'          => $satuanId,
                'jabatan'            => $this->nullableTrim($row['jabatan'] ?? null),
                'satsus'             => $this->nullableTrim($row['satsus'] ?? null),
                'status_keanggotaan' => $this->nullableTrim($row['status'] ?? null) ?? 'Aktif',
                'diklat_terakhir'    => $this->nullableTrim($row['diklat_terakhir'] ?? null),
                'tahun_diklat'       => $this->nullableTrim($row['tahun_diklat'] ?? null),
                'pangkat'            => $this->nullableTrim($row['pangkat'] ?? null),
            ];

            if ($nia !== null) {
                $existing = Anggota::where('nia', $nia)->first();
                if ($existing) {
                    $existing->update($payload);
                    $this->updated++;
                    continue;
                }
            }

            Anggota::create($payload);
            $this->imported++;
        }
    }

    private function nullableTrim(mixed $value): ?string
    {
        $str = trim((string) ($value ?? ''));
        return $str !== '' ? $str : null;
    }

    private function parseDate(mixed $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        try {
            if (is_numeric($value)) {
                return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $value))->format('Y-m-d');
            }
            return Carbon::parse((string) $value)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }
}
