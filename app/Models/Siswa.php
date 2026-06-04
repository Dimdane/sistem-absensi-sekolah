<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $fillable = [
        'nis', 'nama_lengkap', 'kelas', 'jurusan', 'jenis_kelamin', 'no_hp_ortu'
    ];

    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class);
    }
    public function absensiKelas()
{
    return $this->hasMany(AbsensiKelas::class, 'siswa_id');
}
}
