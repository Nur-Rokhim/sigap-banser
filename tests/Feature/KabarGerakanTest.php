<?php

namespace Tests\Feature;

use App\Models\KabarGerakan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KabarGerakanTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $kasatkorcab;
    private User $kasetma;
    private User $adminpers;
    private User $satkoryon;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::create([
            'name' => 'Super', 'username' => 'kg_super', 'email' => 'kg_super@test.id',
            'password' => Hash::make('password'), 'role' => 'super_admin', 'aktif' => true,
        ]);
        $this->kasatkorcab = User::create([
            'name' => 'Kasat', 'username' => 'kg_kasat', 'email' => 'kg_kasat@test.id',
            'password' => Hash::make('password'), 'role' => 'kasatkorcab', 'aktif' => true,
        ]);
        $this->kasetma = User::create([
            'name' => 'Kasetma', 'username' => 'kg_kasetma', 'email' => 'kg_kasetma@test.id',
            'password' => Hash::make('password'), 'role' => 'kasetma', 'aktif' => true,
        ]);
        $this->adminpers = User::create([
            'name' => 'Adminpers', 'username' => 'kg_adminpers', 'email' => 'kg_adminpers@test.id',
            'password' => Hash::make('password'), 'role' => 'admin_adminpers', 'aktif' => true,
        ]);
        $this->satkoryon = User::create([
            'name' => 'Satkoryon', 'username' => 'kg_satkoryon', 'email' => 'kg_satkoryon@test.id',
            'password' => Hash::make('password'), 'role' => 'admin_satkoryon', 'aktif' => true,
        ]);
    }

    public function test_hak_akses_menu_kabar_gerakan(): void
    {
        $this->actingAs($this->satkoryon)->get('/kabar-gerakan')->assertStatus(403);

        foreach ([$this->superAdmin, $this->kasatkorcab, $this->kasetma, $this->adminpers] as $user) {
            $this->actingAs($user)->get('/kabar-gerakan')->assertStatus(200);
        }
    }

    public function test_simpan_kabar_gerakan_dengan_multi_foto_dan_tampil_di_landing_page(): void
    {
        Storage::fake('public');

        $fotoUtama = UploadedFile::fake()->image('apel-utama.jpg', 800, 500);
        $galeri1 = UploadedFile::fake()->image('giat-1.jpg', 800, 500);
        $galeri2 = UploadedFile::fake()->image('giat-2.jpg', 800, 500);

        $response = $this->actingAs($this->adminpers)->post('/kabar-gerakan', [
            'judul'            => 'Apel Siaga Banser Blitar Raya',
            'kategori'         => 'Pengamanan',
            'lokasi'           => 'Alun-alun Kanigoro',
            'tanggal_kegiatan' => '2026-12-23',
            'isi'              => 'Satkorcab Banser Kab. Blitar menggelar apel siaga pengamanan kegiatan masyarakat.',
            'status'           => 'terbit',
            'unggulan'         => '1',
            'foto_utama'       => $fotoUtama,
            'galeri_foto'      => [$galeri1, $galeri2],
        ]);

        $response->assertRedirect('/kabar-gerakan');

        $kabar = KabarGerakan::firstOrFail();
        $this->assertCount(3, $kabar->semuaFoto());

        // Tampil di Landing Page dan halaman baca publik
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Apel Siaga Banser Blitar Raya')
            ->assertSee('kabarCarouselTrack');

        $this->get('/kabar/' . $kabar->slug)
            ->assertStatus(200)
            ->assertSee('Apel Siaga Banser Blitar Raya')
            ->assertSee('Alun-alun Kanigoro');
    }
}
