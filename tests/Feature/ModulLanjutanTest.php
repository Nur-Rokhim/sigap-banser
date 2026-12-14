<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use App\Models\Satuan;
use App\Models\SuratKeluar;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ModulLanjutanTest extends TestCase
{
    use RefreshDatabase;

    private Satuan $satuanA;
    private Satuan $satuanB;
    private User $superAdmin;
    private User $adminSatkoryonA;
    private User $adminSatkoryonB;
    private JenisSurat $jenisSu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->satuanA = Satuan::create(['nama' => 'Satkoryon Kanigoro', 'tingkat' => 'Satkoryon']);
        $this->satuanB = Satuan::create(['nama' => 'Satkoryon Sukorejo', 'tingkat' => 'Satkoryon']);

        $this->superAdmin = User::create([
            'name'      => 'Super Admin',
            'username'  => 'super_mod',
            'email'     => 'super_mod@test.id',
            'password'  => Hash::make('password'),
            'role'      => 'super_admin',
            'aktif'     => true,
        ]);

        $this->adminSatkoryonA = User::create([
            'name'      => 'Admin Kanigoro',
            'username'  => 'satkoryon_a',
            'email'     => 'satkoryon_a@test.id',
            'password'  => Hash::make('password'),
            'role'      => 'admin_satkoryon',
            'satuan_id' => $this->satuanA->id,
            'aktif'     => true,
        ]);

        $this->adminSatkoryonB = User::create([
            'name'      => 'Admin Sukorejo',
            'username'  => 'satkoryon_b',
            'email'     => 'satkoryon_b@test.id',
            'password'  => Hash::make('password'),
            'role'      => 'admin_satkoryon',
            'satuan_id' => $this->satuanB->id,
            'aktif'     => true,
        ]);

        $this->jenisSu = JenisSurat::firstOrCreate(
            ['kode' => 'SU'],
            ['nama' => 'Surat Undangan', 'aktif' => true]
        );
    }

    public function test_whatsapp_service_normalizes_phone_and_builds_url(): void
    {
        $this->assertSame('6281234567890', WhatsAppService::normalizePhone('0812-3456-7890'));
        $url = WhatsAppService::buildShareUrl('Tes Pesan', '081234567890');
        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $url);
    }

    public function test_admin_satkoryon_hanya_mengakses_surat_satuannya_sendiri(): void
    {
        $suratA = SuratKeluar::create([
            'jenis_surat_id' => $this->jenisSu->id,
            'perihal'        => 'Agenda Kanigoro',
            'tgl_surat'      => '2026-12-14',
            'status'         => 'draf',
            'dibuat_oleh'    => $this->adminSatkoryonA->id,
        ]);

        $suratB = SuratKeluar::create([
            'jenis_surat_id' => $this->jenisSu->id,
            'perihal'        => 'Agenda Sukorejo',
            'tgl_surat'      => '2026-12-14',
            'status'         => 'draf',
            'dibuat_oleh'    => $this->adminSatkoryonB->id,
        ]);

        // Index hanya menampilkan surat satuan sendiri
        $this->actingAs($this->adminSatkoryonA)
            ->get('/surat-keluar')
            ->assertStatus(200)
            ->assertSee('Agenda Kanigoro')
            ->assertDontSee('Agenda Sukorejo');

        // Akses detail surat satuan lain ditolak 403
        $this->actingAs($this->adminSatkoryonA)
            ->get("/surat-keluar/{$suratB->id}")
            ->assertStatus(403);

        // Akses detail surat satuan sendiri diizinkan
        $this->actingAs($this->adminSatkoryonA)
            ->get("/surat-keluar/{$suratA->id}")
            ->assertStatus(200);
    }

    public function test_audit_trail_dan_backup_khusus_super_admin(): void
    {
        $this->actingAs($this->adminSatkoryonA)
            ->get('/audit-backup')
            ->assertStatus(403);

        $this->actingAs($this->superAdmin)
            ->get('/audit-backup')
            ->assertStatus(200)
            ->assertSee('Audit Trail');

        $backupResponse = $this->actingAs($this->superAdmin)
            ->post('/audit-backup/backup');

        $backupResponse->assertStatus(200);
        $this->assertStringContainsString('application/sql', (string) $backupResponse->headers->get('Content-Type'));
        $this->assertStringContainsString('DROP TABLE IF EXISTS', $backupResponse->getContent());
    }

    public function test_ekspor_laporan_excel_berhasil(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->get('/laporan/excel?tahun=2026');

        $response->assertStatus(200);
        $this->assertStringContainsString(
            'Laporan-Persuratan-2026.xlsx',
            (string) $response->headers->get('Content-Disposition')
        );
    }
}
