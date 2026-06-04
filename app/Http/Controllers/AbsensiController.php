<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kehadiran;
use App\Models\AbsensiKelas;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\Jadwal;

class AbsensiController extends Controller
{
    // Menampilkan halaman scan barcode
    public function index()
    {
        return view('scan');
    }

    // Memproses data dari barcode scanner
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required'
        ]);

        // Cari siswa berdasarkan NIS dari barcode
        $siswa = Siswa::where('nis', $request->nis)->first();

        if (!$siswa) {
            return back()->with('error', 'Data siswa tidak ditemukan!');
        }

        $hariIni = Carbon::now()->format('Y-m-d');
        $waktuSekarang = Carbon::now()->format('H:i:s');

        // Cek apakah siswa sudah absen hari ini
        $kehadiran = Kehadiran::where('siswa_id', $siswa->id)
            ->where('tanggal', $hariIni)
            ->first();

        if (!$kehadiran) {
            // Jika belum ada data hari ini, catat sebagai JAM MASUK
            Kehadiran::create([
                'siswa_id' => $siswa->id,
                'tanggal' => $hariIni,
                'jam_masuk' => $waktuSekarang
            ]);

            // KIRIM WA KEDATANGAN
            $pesan = "Pemberitahuan dari SMK Industri Kreatif Ghama Caraka:\n\nAnak Anda, *{$siswa->nama_lengkap}*, telah TIBA di sekolah pada pukul {$waktuSekarang}.";
            $this->kirimWA($siswa->no_hp_ortu, $pesan);

            return back()->with('success', 'Selamat Datang, ' . $siswa->nama_lengkap . '!');
        } elseif ($kehadiran->jam_masuk && !$kehadiran->jam_pulang) {
            // Jika sudah absen masuk tapi belum pulang, catat sebagai JAM PULANG
            $kehadiran->update([
                'jam_pulang' => $waktuSekarang
            ]);

            // KIRIM WA KEPULANGAN
            $pesan = "Pemberitahuan dari SMK Industri Kreatif Ghama Caraka:\n\nAnak Anda, *{$siswa->nama_lengkap}*, telah PULANG meninggalkan sekolah pada pukul {$waktuSekarang}.";
            $this->kirimWA($siswa->no_hp_ortu, $pesan);

            return back()->with('success', 'Hati-hati di jalan, ' . $siswa->nama_lengkap . '!');
        } else {
            // Jika sudah absen masuk dan pulang
            return back()->with('info', $siswa->nama_lengkap . ' sudah melakukan absensi lengkap hari ini.');
        }
    }
    public function kelasIndex(Request $request)
    {
        // 1. Ambil data Guru dari User yang sedang login
        $guru = Auth::user()->guru;

        if (!$guru) {
            return redirect('/dashboard')->with('error', 'Akun Anda belum terhubung dengan data Guru. Hubungi Admin.');
        }

        // 2. Deteksi Hari Ini (Konversi ke Bahasa Indonesia sesuai dengan Enum DB)
        $daftarHari = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            0 => 'Minggu'
        ];
        $hariIni = $daftarHari[Carbon::now()->dayOfWeek];

        // 3. Ambil semua daftar jadwal mengajar guru tersebut HARI INI
        $jadwals = Jadwal::with('mapel')
            ->where('guru_id', $guru->id)
            ->where('hari', $hariIni)
            ->get();

        // 4. Cek apakah guru sudah memilih salah satu jadwal di halaman
        $jadwalId = $request->get('jadwal_id');
        $jadwalTerpilih = null;
        $siswaSedia = collect();

        if ($jadwalId) {
            $jadwalTerpilih = Jadwal::with('mapel')->find($jadwalId);

            if ($jadwalTerpilih) {
                $hariIniTanggal = Carbon::now()->format('Y-m-d');

                // Ambil siswa yang kelasnya sesuai dengan jadwal,
                // DAN sudah absen masuk di gerbang hari ini,
                // DAN belum memiliki record absen di jam pelajaran (jadwal) ini
                $siswaSedia = Siswa::where('kelas', $jadwalTerpilih->kelas)
                    ->whereHas('kehadiran', function ($query) use ($hariIniTanggal) {
                        $query->where('tanggal', $hariIniTanggal)->whereNotNull('jam_masuk');
                    })
                    ->whereDoesntHave('absensiKelas', function ($query) use ($jadwalId, $hariIniTanggal) {
                        $query->where('jadwal_id', $jadwalId)->where('tanggal', $hariIniTanggal);
                    })
                    ->get();
            }
        }

        return view('kelas', compact('jadwals', 'jadwalTerpilih', 'siswaSedia'));
    }

    // Memproses hasil swipe Guru via AJAX (JSON)
    public function updateStatus(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jadwal_id' => 'required|exists:jadwal,id',
            'status' => 'required|in:hadir,alpa'
        ]);

        $waktuSekarang = Carbon::now()->format('H:i:s');
        $hariIni = Carbon::now()->format('Y-m-d');

        // 1. Simpan data absensi kelas baru
        $absensi = AbsensiKelas::create([
            'siswa_id' => $request->siswa_id,
            'jadwal_id' => $request->jadwal_id,
            'tanggal' => $hariIni,
            'status_kehadiran' => $request->status,
            'waktu_swipe' => $waktuSekarang
        ]);

        // 2. Ambil informasi detail untuk WhatsApp jika statusnya ALPA
        if ($request->status === 'alpa') {
            $siswa = Siswa::find($request->siswa_id);
            $jadwal = Jadwal::with(['mapel', 'guru'])->find($request->jadwal_id);

            $pesan = "⚠️ *PERINGATAN ABSENSI KELAS* ⚠️\nSMK Industri Kreatif Ghama Caraka\n\nBapak/Ibu, anak Anda *{$siswa->nama_lengkap}* terdeteksi masuk gerbang sekolah pagi ini, namun *TIDAK HADIR (Alpa)* di dalam kelas pada jam pelajaran berikut:\n\n"
                . "• Mata Pelajaran: *{$jadwal->mapel->nama_mapel}*\n"
                . "• Guru Pengampu: *{$jadwal->guru->nama_guru}*\n"
                . "• Jam Pelajaran: {$jadwal->jam_mulai} - {$jadwal->jam_selesai} WIB\n\n"
                . "Mohon segera menghubungi pihak sekolah untuk konfirmasi.";

            $this->kirimWA($siswa->no_hp_ortu, $pesan);
        }

        return response()->json(['success' => true, 'message' => 'Absensi berhasil direkam!']);
    }
    private function kirimWA($target, $pesan)
    {
        $token = env('FONNTE_TOKEN');

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->post('https://api.fonnte.com/send', [
                'target' => $target,
                'message' => $pesan,
                'countryCode' => '62', // Otomatis mengonversi nomor 08... menjadi 628...
            ]);

            return $response->json();
        } catch (\Exception $e) {
            // Jika gagal kirim (misal server down), aplikasi tidak akan crash
            return false;
        }
    }
}
