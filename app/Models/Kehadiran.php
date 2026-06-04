<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    protected $table = 'kehadiran';
    protected $fillable = [
        'siswa_id', 'tanggal', 'jam_masuk', 'jam_pulang', 
        'waktu_validasi_kelas', 'status_kehadiran'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
