<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Sistem Absensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-4xl w-full text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Sistem Absensi Digital</h1>
        <p class="text-slate-400 mb-12">Silakan pilih gerbang masuk sesuai dengan keperluan operasional Anda.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <a href="{{ route('scan.index') }}"
                class="group bg-slate-800 border border-slate-700 rounded-2xl p-8 hover:bg-slate-700 hover:border-indigo-500 transition-all duration-300 transform hover:-translate-y-2 shadow-xl">
                <div
                    class="w-20 h-20 mx-auto bg-indigo-500/20 text-indigo-400 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                        </path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-white mb-2">Mesin Scanner</h2>
                <p class="text-sm text-slate-400">Mode layar penuh untuk mendeteksi barcode ID Card siswa di gerbang
                    kedatangan.</p>
            </a>

            <a href="{{ route('login') }}"
                class="group bg-slate-800 border border-slate-700 rounded-2xl p-8 hover:bg-slate-700 hover:border-emerald-500 transition-all duration-300 transform hover:-translate-y-2 shadow-xl">
                <div
                    class="w-20 h-20 mx-auto bg-emerald-500/20 text-emerald-400 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-white mb-2">Portal Pegawai</h2>
                <p class="text-sm text-slate-400">Login untuk Administrator dan Guru (Akses Dashboard Master & Validasi
                    Kelas).</p>
            </a>

        </div>

        <div class="mt-12 text-slate-500 text-xs">
            &copy; 2026 SMK Industri Kreatif Ghama Caraka
        </div>
    </div>

</body>

</html>