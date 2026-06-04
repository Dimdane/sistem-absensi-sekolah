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
        Schema::create('kehadiran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->date('tanggal');
            
            // Log Absensi Gerbang (Mesin Barcode)
            $table->time('jam_masuk')->nullable(); 
            $table->time('jam_pulang')->nullable(); 
            
            // Log Absensi Kelas (Swipe Guru)
            $table->time('waktu_validasi_kelas')->nullable(); 
            $table->enum('status_kehadiran', ['hadir', 'alpa', 'izin', 'sakit'])->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kehadirans');
    }
};
