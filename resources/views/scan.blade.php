<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Gerbang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Sembunyikan kursor dan bentuk input agar terlihat seperti elemen mesin */
        .scan-input {
            opacity: 0;
            position: absolute;
            z-index: -1;
        }
    </style>
</head>

<body class="bg-slate-900 text-white min-h-screen flex flex-col items-center justify-center p-4" onclick="keepFocus()">

    <div class="max-w-md w-full bg-slate-800 rounded-2xl shadow-2xl overflow-hidden border border-slate-700">
        <div class="bg-indigo-600 p-6 text-center">
            <h1 class="text-3xl font-bold">SCAN KARTU PELAJAR</h1>
            <p class="text-indigo-200 mt-2 text-sm">Arahkan barcode ke mesin pemindai</p>
        </div>

        <div class="p-8 text-center">
            <div
                class="relative w-48 h-48 mx-auto mb-8 border-4 border-dashed border-slate-500 rounded-xl flex items-center justify-center">
                <svg class="w-20 h-20 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                    </path>
                </svg>
                <div
                    class="absolute top-0 left-0 w-full h-1 bg-red-500 shadow-[0_0_10px_red] animate-[scan_2s_ease-in-out_infinite]">
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-500/20 text-green-400 border border-green-500/50 rounded-lg p-4 mb-4">
                    <p class="font-bold text-lg">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-500/20 text-red-400 border border-red-500/50 rounded-lg p-4 mb-4">
                    <p class="font-bold">{{ session('error') }}</p>
                </div>
            @endif

            @if(session('info'))
                <div class="bg-blue-500/20 text-blue-400 border border-blue-500/50 rounded-lg p-4 mb-4">
                    <p class="font-bold">{{ session('info') }}</p>
                </div>
            @endif

            <p class="text-slate-400 text-sm">Sistem siap... Silakan scan kartu Anda.</p>
        </div>

        <form action="{{ route('scan.store') }}" method="POST">
            @csrf
            <input type="text" name="nis" id="nis_input" class="scan-input" autocomplete="off" autofocus>
        </form>
    </div>

    <style>
        @keyframes scan {
            0% {
                top: 0;
            }

            50% {
                top: 100%;
            }

            100% {
                top: 0;
            }
        }
    </style>

    <script>
        // Trik agar input tetap aktif meskipun layar diklik sembarangan
        const inputField = document.getElementById('nis_input');

        function keepFocus() {
            inputField.focus();
        }

        inputField.addEventListener('blur', keepFocus);

        // Agar alert menghilang otomatis setelah 3 detik
        setTimeout(() => {
            const alerts = document.querySelectorAll('.bg-green-500\\/20, .bg-red-500\\/20, .bg-blue-500\\/20');
            alerts.forEach(alert => alert.style.display = 'none');
        }, 3000);
    </script>
</body>

</html>