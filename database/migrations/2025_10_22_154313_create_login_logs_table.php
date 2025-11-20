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
        // Resep untuk membuat tabel 'login_logs'
        Schema::create('login_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // Kolom untuk ID pengguna
            $table->string('ip_address')->nullable(); // Alamat IP
            $table->timestamp('login_at')->useCurrent(); // Waktu login
            
            // Ini membuat 'foreign key' yang menghubungkan ke tabel 'users'
            // Jadi kita tahu log ini milik siapa
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('login_logs');
    }
};