<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ini adalah "resep" untuk membuat tabel 'laporan'
        Schema::create('laporan', function (Blueprint $table) {
            $table->id(); // Membuat kolom ID otomatis
            $table->string('nama_lengkap');
            $table->string('email');
            $table->string('telepon');
            $table->string('kategori');
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('lokasi');
            $table->string('bukti')->nullable(); // Boleh kosong (opsional)
            $table->string('status')->default('Menunggu'); // Otomatis terisi 'Menunggu'
            $table->timestamps(); // Otomatis membuat kolom created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};