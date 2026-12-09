<?php

namespace Tests\Unit;

use App\Models\JenisSurat;
use App\Models\SuratKeluar;
use App\Models\User;
use App\Services\NomorSuratService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NomorSuratServiceTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private JenisSurat $jenisSu;
    private JenisSurat $jenisSph;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name'     => 'Kasatkorcab Test',
            'username' => 'kasatkorcab_test',
            'email'    => 'kasat@test.id',
            'password' => Hash::make('password'),
            'role'     => 'kasatkorcab',
            'aktif'    => true,
        ]);

        $this->jenisSu = JenisSurat::firstOrCreate(
            ['kode' => 'SU'],
            ['nama' => 'Surat Undangan', 'aktif' => true]
        );

        $this->jenisSph = JenisSurat::firstOrCreate(
            ['kode' => 'SPH'],
            ['nama' => 'Surat Perintah Harian', 'aktif' => true]
        );
    }

    public function test_format_nomor_dan_kode_verifikasi_terbit_benar(): void
    {
        $this->actingAs($this->user);

        $surat = SuratKeluar::create([
            'jenis_surat_id' => $this->jenisSu->id,
            'tujuan'         => 'Satkoryon Kanigoro',
            'perihal'        => 'Rapat Koordinasi Cabang',
            'tgl_surat'      => '2026-10-15',
            'status'         => 'verifikasi',
            'dibuat_oleh'    => $this->user->id,
        ]);

        $service = app(NomorSuratService::class);
        $hasil = $service->terbitkan($surat);

        $this->assertSame('001/SKC-SU/X/2026', $hasil->nomor_surat);
        $this->assertSame(1, $hasil->no_urut);
        $this->assertSame(10, $hasil->bulan);
        $this->assertSame(2026, $hasil->tahun);
        $this->assertSame('disetujui', $hasil->status);
        $this->assertNotEmpty($hasil->kode_verifikasi);
        $this->assertSame($this->user->id, $hasil->disetujui_oleh);
    }

    public function test_urutan_naik_terpisah_per_jenis_surat(): void
    {
        $service = app(NomorSuratService::class);

        $su1 = SuratKeluar::create([
            'jenis_surat_id' => $this->jenisSu->id,
            'perihal'        => 'Undangan 1',
            'tgl_surat'      => '2026-05-10',
            'status'         => 'verifikasi',
            'dibuat_oleh'    => $this->user->id,
        ]);
        $su2 = SuratKeluar::create([
            'jenis_surat_id' => $this->jenisSu->id,
            'perihal'        => 'Undangan 2',
            'tgl_surat'      => '2026-05-11',
            'status'         => 'verifikasi',
            'dibuat_oleh'    => $this->user->id,
        ]);
        $sph1 = SuratKeluar::create([
            'jenis_surat_id' => $this->jenisSph->id,
            'perihal'        => 'Perintah Harian 1',
            'tgl_surat'      => '2026-05-12',
            'status'         => 'verifikasi',
            'dibuat_oleh'    => $this->user->id,
        ]);

        $this->assertSame('001/SKC-SU/V/2026', $service->terbitkan($su1)->nomor_surat);
        $this->assertSame('002/SKC-SU/V/2026', $service->terbitkan($su2)->nomor_surat);
        $this->assertSame('001/SKC-SPH/V/2026', $service->terbitkan($sph1)->nomor_surat);
    }

    public function test_urutan_mulai_dari_001_saat_tahun_berganti(): void
    {
        $service = app(NomorSuratService::class);

        $surat2026 = SuratKeluar::create([
            'jenis_surat_id' => $this->jenisSu->id,
            'perihal'        => 'Akhir Tahun 2026',
            'tgl_surat'      => '2026-12-30',
            'status'         => 'verifikasi',
            'dibuat_oleh'    => $this->user->id,
        ]);
        $surat2027 = SuratKeluar::create([
            'jenis_surat_id' => $this->jenisSu->id,
            'perihal'        => 'Awal Tahun 2027',
            'tgl_surat'      => '2027-01-05',
            'status'         => 'verifikasi',
            'dibuat_oleh'    => $this->user->id,
        ]);

        $this->assertSame('001/SKC-SU/XII/2026', $service->terbitkan($surat2026)->nomor_surat);
        $this->assertSame('001/SKC-SU/I/2027', $service->terbitkan($surat2027)->nomor_surat);
    }

    public function test_surat_yang_sudah_bernomor_tidak_diberi_nomor_lagi(): void
    {
        $service = app(NomorSuratService::class);

        $surat = SuratKeluar::create([
            'jenis_surat_id' => $this->jenisSu->id,
            'perihal'        => 'Surat Idempoten',
            'tgl_surat'      => '2026-08-17',
            'status'         => 'verifikasi',
            'dibuat_oleh'    => $this->user->id,
        ]);

        $pertama = $service->terbitkan($surat);
        $kedua = $service->terbitkan($pertama);

        $this->assertSame($pertama->nomor_surat, $kedua->nomor_surat);
        $this->assertSame(1, $kedua->no_urut);
    }

    public function test_penerbitan_beruntun_tidak_menghasilkan_nomor_ganda(): void
    {
        $service = app(NomorSuratService::class);
        $numbers = [];

        for ($i = 1; $i <= 5; $i++) {
            $surat = SuratKeluar::create([
                'jenis_surat_id' => $this->jenisSph->id,
                'perihal'        => "Perintah #{$i}",
                'tgl_surat'      => '2026-11-10',
                'status'         => 'verifikasi',
                'dibuat_oleh'    => $this->user->id,
            ]);
            $numbers[] = $service->terbitkan($surat)->nomor_surat;
        }

        $this->assertCount(5, array_unique($numbers));
        $this->assertSame('005/SKC-SPH/XI/2026', $numbers[4]);
    }
}
