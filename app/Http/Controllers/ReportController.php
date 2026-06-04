<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AbsensiKelas;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Setel default pencarian ke hari ini jika tidak ada input
        $tanggalCari = $request->input('tanggal', Carbon::now()->format('Y-m-d'));
        $kelasCari = $request->input('kelas');

        // Tarik data absensi beserta relasi ke Siswa, Jadwal, Mapel, dan Guru
        $query = AbsensiKelas::with(['siswa', 'jadwal.mapel', 'jadwal.guru'])
                             ->whereDate('tanggal', $tanggalCari);

        // Jika form filter kelas diisi, tambahkan kondisi pencarian
        if ($kelasCari) {
            $query->whereHas('siswa', function($q) use ($kelasCari) {
                $q->where('kelas', 'LIKE', '%' . $kelasCari . '%');
            });
        }

        // Eksekusi pencarian
        $laporans = $query->latest()->get();

        return view('laporan.index', compact('laporans', 'tanggalCari', 'kelasCari'));
    }
    // Fungsi untuk mencetak laporan (Membuka tab baru)
    public function cetak(Request $request)
    {
        $tanggalCari = $request->input('tanggal', Carbon::now()->format('Y-m-d'));
        $kelasCari = $request->input('kelas');

        $query = AbsensiKelas::with(['siswa', 'jadwal.mapel', 'jadwal.guru'])
                             ->whereDate('tanggal', $tanggalCari);

        if ($kelasCari) {
            $query->whereHas('siswa', function($q) use ($kelasCari) {
                $q->where('kelas', 'LIKE', '%' . $kelasCari . '%');
            });
        }

        $laporans = $query->latest()->get();

        return view('laporan.cetak', compact('laporans', 'tanggalCari', 'kelasCari'));
    }
}