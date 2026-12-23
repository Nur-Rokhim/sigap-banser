<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ubah kolom tujuan menjadi TEXT (multi-baris) dan tambah kolom lampiran opsional.
     */
    public function up(): void
    {
        Schema::table('surat_keluar', function (Blueprint $table) {
            $table->text('tujuan')->nullable()->change();
            $table->string('lampiran', 150)->nullable()->after('tujuan');
            $table->longText('isi_lampiran')->nullable()->after('lampiran');
        });
    }

    /**
     * Kembalikan perubahan kolom surat_keluar.
     */
    public function down(): void
    {
        Schema::table('surat_keluar', function (Blueprint $table) {
            $table->dropColumn(['lampiran', 'isi_lampiran']);
            $table->string('tujuan', 150)->nullable()->change();
        });
    }
};
