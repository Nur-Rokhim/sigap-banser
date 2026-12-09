<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AnggotaTemplateExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles
{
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

    public function array(): array
    {
        return [
            [
                '3505010001',
                '3505011203950001',
                'Ahmad Fauzi (Contoh - Hapus Baris Ini)',
                'L',
                'Blitar',
                '1995-03-12',
                'O',
                '081234567890',
                'S1',
                'Wiraswasta',
                'Jl. Merdeka No. 10, Kanigoro, Blitar',
                'Satkoryon 01 Kec. Kanigoro',
                'Anggota',
                'BAGANA',
                'Aktif',
                'Diklatsar',
                '2022',
                'Banser Pratama',
            ],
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
