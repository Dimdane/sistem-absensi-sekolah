<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbsensiKelas extends Model
{
    protected $table = 'absensi_kelas';
protected $fillable = ['siswa_id', 'jadwal_id', 'tanggal', 'status_kehadiran', 'waktu_swipe'];
}
