<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';
    protected $fillable = ['guru_id', 'mapel_id', 'kelas', 'hari', 'jam_mulai', 'jam_selesai'];

    // Relasi ke tabel Mapel
    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }

    // Relasi ke tabel Guru (dibutuhkan juga untuk notifikasi WA nanti)
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }
}
