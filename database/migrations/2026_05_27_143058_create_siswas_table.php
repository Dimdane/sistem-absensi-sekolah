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
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->string('nis', 20)->unique(); 
            $table->string('nama_lengkap');
            $table->string('kelas', 10); // Contoh: VII, X, XI
            $table->string('jurusan', 50)->nullable(); // Contoh: RPL, PPLG, PSPT
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('no_hp_ortu', 20); // Nomor tujuan WhatsApp Gateway
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
