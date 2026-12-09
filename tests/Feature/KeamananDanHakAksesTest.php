<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use App\Models\SuratKeluar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KeamananDanHakAksesTest extends TestCase
{
    use RefreshDatabase;

    private User $kasatkorcab;
    private User $anggota;
    private JenisSurat $jenisSu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kasatkorcab = User::create([
            'name'     => 'Kasatkorcab Blitar',
            'username' => 'kasat_feat',
            'email'    => 'kasat_feat@test.id',
            'password' => Hash::make('password'),
            'role'     => 'kasatkorcab',
            'aktif'    => true,
        ]);

        $this->anggota = User::create([
            'name'     => 'Anggota Biasa',
            'username' => 'anggota_feat',
            'email'    => 'anggota_feat@test.id',
            'password' => Hash::make('password'),
            'role'     => 'anggota',
            'aktif'    => true,
        ]);

        $this->jenisSu = JenisSurat::firstOrCreate(
            ['kode' => 'SU'],
            ['nama' => 'Surat Undangan', 'aktif' => true]
        );
    }

    public function test_guest_diarahkan_ke_login_pada_rute_terproteksi(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/surat-keluar')->assertRedirect('/login');
        $this->get('/surat-masuk')->assertRedirect('/login');
        $this->get('/laporan')->assertRedirect('/login');
    }

    public function test_landing_page_dapat_diakses_publik(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('SIGAP BANSER');
        $response->assertSee('PROVOST');
        $response->assertSee('BALAKAR');
    }

    public function test_logout_mengarahkan_ke_landing_page(): void
    {
        $response = $this->actingAs($this->kasatkorcab)->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_verifikasi_qr_surat_sah_dan_tidak_sah(): void
    {
        $suratSah = SuratKeluar::create([
            'jenis_surat_id'  => $this->jenisSu->id,
            'no_urut'         => 1,
            'bulan'           => 12,
            'tahun'           => 2026,
            'nomor_surat'     => '001/SKC-SU/XII/2026',
            'kode_verifikasi' => 'VALIDQR12345',
            'perihal'         => 'Apel Kesetiaan NKRI',
            'tgl_surat'       => '2026-12-09',
            'status'          => 'disetujui',
            'dibuat_oleh'     => $this->kasatkorcab->id,
        ]);

        $this->get('/verifikasi/' . $suratSah->kode_verifikasi)
            ->assertStatus(200)
            ->assertSee('DOKUMEN SAH')
            ->assertSee('001/SKC-SU/XII/2026');

        $this->get('/verifikasi/KODEPALSU999')
            ->assertStatus(200)
            ->assertSee('DOKUMEN TIDAK DITEMUKAN');
    }

    public function test_hak_akses_setujui_surat_keluar(): void
    {
        $surat = SuratKeluar::create([
            'jenis_surat_id' => $this->jenisSu->id,
            'perihal'        => 'Rapat Kerja Satkorcab',
            'tgl_surat'      => '2026-12-09',
            'status'         => 'verifikasi',
            'dibuat_oleh'    => $this->kasatkorcab->id,
        ]);

        // Peran anggota tidak boleh menyetujui surat
        $this->actingAs($this->anggota)
            ->post("/surat-keluar/{$surat->id}/setujui")
            ->assertStatus(403);

        // Peran kasatkorcab boleh menyetujui surat dan menerbitkan nomor
        $this->actingAs($this->kasatkorcab)
            ->post("/surat-keluar/{$surat->id}/setujui")
            ->assertRedirect("/surat-keluar/{$surat->id}");

        $surat->refresh();
        $this->assertSame('disetujui', $surat->status);
        $this->assertNotNull($surat->nomor_surat);
        $this->assertNotNull($surat->kode_verifikasi);
    }

    public function test_keamanan_upload_menolak_file_berbahaya_pada_surat_masuk(): void
    {
        $fakePhpFile = UploadedFile::fake()->create('shell.php', 100, 'application/x-php');

        $response = $this->actingAs($this->kasatkorcab)
            ->post('/surat-masuk', [
                'no_surat'     => '009/EXT/2026',
                'dari'         => 'PCNU Blitar',
                'perihal'      => 'Uji Keamanan Upload',
                'tgl_diterima' => '2026-12-09',
                'file_scan'    => $fakePhpFile,
            ]);

        $response->assertSessionHasErrors('file_scan');
    }
}
