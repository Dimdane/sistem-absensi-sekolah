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
        Schema::create('jadwal', function (Blueprint $table) {
        $table->id();
        $table->foreignId('guru_id')->constrained('guru')->onDelete('cascade');
        $table->foreignId('mapel_id')->constrained('mapel')->onDelete('cascade');
        $table->string('kelas', 20); // Contoh: VII-A, XI RPL 1
        $table->enum('hari', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']);
        $table->time('jam_mulai');
        $table->time('jam_selesai');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};
