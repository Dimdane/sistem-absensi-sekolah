<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Guru;
use App\Models\Mapel;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        // Mengambil semua data jadwal beserta relasi guru dan mapelnya
        $jadwals = Jadwal::with(['guru', 'mapel'])->latest()->get();
        return view('jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        // Mengambil data guru dan mapel untuk pilihan di form dropdown
        $gurus = Guru::all();
        $mapels = Mapel::all();
        return view('jadwal.create', compact('gurus', 'mapels'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'guru_id' => 'required|exists:guru,id',
            'mapel_id' => 'required|exists:mapel,id',
            'kelas' => 'required|string|max:20',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        // 2. Simpan ke database
        Jadwal::create($request->all());

        return redirect()->route('jadwal.index')->with('success', 'Jadwal Pelajaran berhasil ditambahkan!');
    }

    public function destroy(string $id)
    {
        Jadwal::findOrFail($id)->delete();
        return redirect()->route('jadwal.index')->with('success', 'Jadwal Pelajaran berhasil dihapus!');
    }
}