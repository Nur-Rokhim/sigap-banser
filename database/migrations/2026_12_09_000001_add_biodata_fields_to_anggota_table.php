<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom biodata, keorganisasian, diklat, dan berkas pada tabel anggota.
     */
    public function up(): void
    {
        Schema::table('anggota', function (Blueprint $table) {
            $table->string('nik', 20)->nullable()->after('nia');
            $table->string('tempat_lahir', 100)->nullable()->after('nama');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->enum('jenis_kelamin', ['L', 'P'])->default('L')->nullable()->after('tanggal_lahir');
            $table->text('alamat')->nullable()->after('jenis_kelamin');
            $table->string('no_hp', 25)->nullable()->after('alamat');
            $table->string('golongan_darah', 5)->nullable()->after('no_hp');
            $table->string('pendidikan', 50)->nullable()->after('golongan_darah');
            $table->string('pekerjaan', 100)->nullable()->after('pendidikan');
            $table->string('foto', 255)->nullable()->after('pekerjaan');

            $table->string('satsus', 60)->nullable()->after('satuan_id');
            $table->string('status_keanggotaan', 30)->default('Aktif')->after('satsus');
            $table->string('diklat_terakhir', 60)->nullable()->after('status_keanggotaan');
            $table->string('tahun_diklat', 10)->nullable()->after('diklat_terakhir');
            $table->string('pangkat', 60)->nullable()->after('tahun_diklat');
            $table->string('dokumen_pendukung', 255)->nullable()->after('pangkat');
        });
    }

    /**
     * Hapus kolom tambahan tabel anggota.
     */
    public function down(): void
    {
        Schema::table('anggota', function (Blueprint $table) {
            $table->dropColumn([
                'nik',
                'tempat_lahir',
                'tanggal_lahir',
                'jenis_kelamin',
                'alamat',
                'no_hp',
                'golongan_darah',
                'pendidikan',
                'pekerjaan',
                'foto',
                'satsus',
                'status_keanggotaan',
                'diklat_terakhir',
                'tahun_diklat',
                'pangkat',
                'dokumen_pendukung',
            ]);
        });
    }
};
