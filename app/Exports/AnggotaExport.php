<?php

namespace App\Exports;

use App\Models\Anggota;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AnggotaExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected ?string $search = null,
        protected ?string $satuanId = null,
        protected ?string $diklat = null,
        protected ?string $status = null,
    ) {}

    public function collection()
    {
        $query = Anggota::with('satuan');

        if (!empty($this->search)) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('nia', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        if (!empty($this->satuanId)) {
            $query->where('satuan_id', $this->satuanId);
        }

        if (!empty($this->diklat)) {
            $query->where('diklat_terakhir', $this->diklat);
        }

        if (!empty($this->status)) {
            $query->where('status_keanggotaan', $this->status);
        }

        return $query->orderBy('nama')->get();
    }

    public function headings(): array
    {
        return [
            'NIA',
            'NIK',
            'Nama Lengkap',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Golongan Darah',
            'No HP',
            'Pendidikan',
            'Pekerjaan',
            'Alamat',
            'Satuan',
            'Jabatan',
            'Satsus',
            'Status',
            'Diklat Terakhir',
            'Tahun Diklat',
            'Pangkat',
        ];
    }

    public function map($anggota): array
    {
        return [
            $anggota->nia ?? '',
            $anggota->nik ?? '',
            $anggota->nama,
            $anggota->jenis_kelamin ?? 'L',
            $anggota->tempat_lahir ?? '',
            $anggota->tanggal_lahir ? $anggota->tanggal_lahir->format('Y-m-d') : '',
            $anggota->golongan_darah ?? '',
            $anggota->no_hp ?? '',
            $anggota->pendidikan ?? '',
            $anggota->pekerjaan ?? '',
            $anggota->alamat ?? '',
            $anggota->satuan?->nama ?? '',
            $anggota->jabatan ?? '',
            $anggota->satsus ?? '',
            $anggota->status_keanggotaan ?? 'Aktif',
            $anggota->diklat_terakhir ?? '',
            $anggota->tahun_diklat ?? '',
            $anggota->pangkat ?? '',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType'   => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '5A0E14'],
                ],
            ],
        ];
    }
}
