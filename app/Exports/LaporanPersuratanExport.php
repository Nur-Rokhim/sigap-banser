<?php

namespace App\Exports;

use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanPersuratanExport implements WithMultipleSheets
{
    public function __construct(
        protected int $tahun,
        protected string $bulan = '',
        protected string $jenis = '',
    ) {}

    public function sheets(): array
    {
        return [
            new LaporanSuratKeluarSheet($this->tahun, $this->bulan, $this->jenis),
            new LaporanSuratMasukSheet($this->tahun, $this->bulan),
        ];
    }
}

class LaporanSuratKeluarSheet implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles, WithTitle
{
    public function __construct(
        protected int $tahun,
        protected string $bulan = '',
        protected string $jenis = '',
    ) {}

    public function title(): string
    {
        return 'Surat Keluar';
    }

    public function headings(): array
    {
        return ['No', 'Nomor Surat', 'Jenis', 'Tanggal Surat', 'Tujuan', 'Perihal', 'Status', 'Kode Verifikasi'];
    }

    public function collection()
    {
        $rows = SuratKeluar::with('jenis')
            ->whereYear('tgl_surat', $this->tahun)
            ->when($this->bulan !== '', fn($q) => $q->whereMonth('tgl_surat', (int) $this->bulan))
            ->when($this->jenis !== '', fn($q) => $q->whereHas('jenis', fn($j) => $j->where('kode', $this->jenis)))
            ->orderBy('tgl_surat', 'desc')
            ->get();

        return $rows->values()->map(function ($item, $idx) {
            return [
                $idx + 1,
                $item->nomor_surat ?? 'DRAF',
                $item->jenis->kode ?? '-',
                $item->tgl_surat ? Carbon::parse($item->tgl_surat)->format('d/m/Y') : '-',
                $item->tujuan ?? '-',
                $item->perihal,
                strtoupper($item->status),
                $item->kode_verifikasi ?? '-',
            ];
        });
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

class LaporanSuratMasukSheet implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles, WithTitle
{
    public function __construct(
        protected int $tahun,
        protected string $bulan = '',
    ) {}

    public function title(): string
    {
        return 'Surat Masuk';
    }

    public function headings(): array
    {
        return ['No', 'Nomor Surat', 'Pengirim / Dari', 'Perihal', 'Tanggal Surat', 'Tanggal Diterima', 'Status'];
    }

    public function collection()
    {
        $rows = SuratMasuk::whereYear('tgl_diterima', $this->tahun)
            ->when($this->bulan !== '', fn($q) => $q->whereMonth('tgl_diterima', (int) $this->bulan))
            ->orderBy('tgl_diterima', 'desc')
            ->get();

        return $rows->values()->map(function ($item, $idx) {
            return [
                $idx + 1,
                $item->no_surat,
                $item->dari,
                $item->perihal,
                $item->tgl_surat ? Carbon::parse($item->tgl_surat)->format('d/m/Y') : '-',
                $item->tgl_diterima ? Carbon::parse($item->tgl_diterima)->format('d/m/Y') : '-',
                strtoupper($item->status),
            ];
        });
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType'   => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1F1A1C'],
                ],
            ],
        ];
    }
}
