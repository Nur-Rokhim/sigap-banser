<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel kabar_gerakan untuk berita dan galeri kegiatan Kebanseran.
     */
    public function up(): void
    {
        Schema::create('kabar_gerakan', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 200);
            $table->string('slug', 220)->unique();
            $table->string('kategori', 60)->default('Kegiatan');
            $table->string('ringkasan', 400)->nullable();
            $table->longText('isi');
            $table->string('lokasi', 150)->nullable();
            $table->date('tanggal_kegiatan')->nullable();
            $table->string('foto_utama', 255)->nullable();
            $table->json('galeri_foto')->nullable();
            $table->enum('status', ['terbit', 'draf'])->default('terbit');
            $table->boolean('unggulan')->default(false);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel kabar_gerakan.
     */
    public function down(): void
    {
        Schema::dropIfExists('kabar_gerakan');
    }
};
