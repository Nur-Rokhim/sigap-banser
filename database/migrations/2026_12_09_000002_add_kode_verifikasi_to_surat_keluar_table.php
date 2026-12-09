<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Tambahkan kode_verifikasi, disetujui_oleh, dan disetujui_pada pada surat_keluar.
     */
    public function up(): void
    {
        Schema::table('surat_keluar', function (Blueprint $table) {
            $table->string('kode_verifikasi', 32)->nullable()->unique()->after('nomor_surat');
            $table->unsignedBigInteger('disetujui_oleh')->nullable()->after('dibuat_oleh');
            $table->timestamp('disetujui_pada')->nullable()->after('disetujui_oleh');
        });

        // Backfill surat yang sudah berstatus disetujui/terkirim
        $approved = DB::table('surat_keluar')
            ->whereIn('status', ['disetujui', 'terkirim'])
            ->whereNull('kode_verifikasi')
            ->get(['id', 'updated_at']);

        foreach ($approved as $row) {
            DB::table('surat_keluar')
                ->where('id', $row->id)
                ->update([
                    'kode_verifikasi' => strtoupper(Str::random(12)),
                    'disetujui_pada'  => $row->updated_at ?? now(),
                ]);
        }
    }

    /**
     * Hapus kolom verifikasi dari surat_keluar.
     */
    public function down(): void
    {
        Schema::table('surat_keluar', function (Blueprint $table) {
            $table->dropColumn(['kode_verifikasi', 'disetujui_oleh', 'disetujui_pada']);
        });
    }
};
