<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Kelas - Mode Swipe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .swipe-card {
            transition: transform 0.3s ease, opacity 0.3s ease;
            cursor: grab;
            user-select: none;
        }

        .swipe-card:active {
            cursor: grabbing;
        }
    </style>
</head>

<body class="bg-slate-900 text-white min-h-screen flex flex-col justify-between">

    <header class="bg-slate-800 border-b border-slate-700 p-4 shadow-md">
        <div class="max-w-md mx-auto flex flex-col items-center">
            <h1 class="text-xl font-bold text-emerald-400">PRESENSI KELAS DIGITAL</h1>
            <p class="text-xs text-slate-400 mt-1">Sistem Validasi Jam Pelajaran Dinamis</p>

            <form method="GET" action="{{ route('kelas.index') }}" class="w-full mt-4">
                <select name="jadwal_id" onchange="this.form.submit()"
                    class="w-full bg-slate-900 border border-slate-600 rounded-xl px-3 py-2.5 text-sm text-slate-200 focus:outline-none focus:border-emerald-500">
                    <option value="">-- Pilih Jadwal Mengajar Anda Hari Ini --</option>
                    @foreach($jadwals as $j)
                        <option value="{{ $j->id }}" {{ request('jadwal_id') == $j->id ? 'selected' : '' }}>
                            {{ $j->kelas }} - {{ $j->mapel->nama_mapel }}
                            ({{ substr($j->jam_mulai, 0, 5) }}-{{ substr($j->jam_selesai, 0, 5) }})
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </header>

    <main class="flex-grow flex items-center justify-center p-4 relative overflow-hidden">

        @if(!$jadwalTerpilih)
            <div class="text-center p-6 bg-slate-800 border border-slate-700 rounded-2xl max-w-sm">
                <p class="text-slate-400 text-sm">Silakan pilih jadwal kelas yang akan Anda ajar hari ini pada menu dropdown
                    di atas terlebih dahulu.</p>
            </div>
        @elseif($siswaSedia->isEmpty())
            <div class="text-center p-6 bg-slate-800 border border-slate-700 rounded-2xl max-w-sm">
                <svg class="w-12 h-12 mx-auto text-emerald-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h2 class="text-md font-bold text-slate-300">Tidak Ada Antrean Siswa</h2>
                <p class="text-xs text-slate-500 mt-1">Semua siswa kelas {{ $jadwalTerpilih->kelas }} yang masuk hari ini
                    telah tervalidasi atau belum ada siswa yang melintasi gerbang pagi tadi.</p>
            </div>
        @else
            @foreach($siswaSedia as $index => $siswa)
                <div id="card-{{ $siswa->id }}"
                    class="swipe-card absolute w-full max-w-sm bg-slate-800 rounded-3xl border border-slate-700 shadow-2xl p-6 flex flex-col justify-between h-[380px]"
                    style="z-index: {{ 100 - $index }};" data-siswa-id="{{ $siswa->id }}"
                    data-jadwal-id="{{ $jadwalTerpilih->id }}">

                    <div>
                        <div class="flex justify-between items-center">
                            <span
                                class="bg-emerald-500/20 text-emerald-400 text-xs px-3 py-1 rounded-full border border-emerald-500/30 font-semibold tracking-wide">
                                {{ $jadwalTerpilih->kelas }}
                            </span>
                            <span class="text-xs text-slate-500 font-mono">NIS: {{ $siswa->nis }}</span>
                        </div>

                        <div class="mt-8 text-center">
                            <div
                                class="w-20 h-20 mx-auto bg-gradient-to-tr from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-2xl font-bold shadow-md">
                                {{ strtoupper(substr($siswa->nama_lengkap, 0, 2)) }}
                            </div>
                            <h2 class="text-xl font-bold mt-4 text-slate-100 tracking-tight">{{ $siswa->nama_lengkap }}</h2>
                            <p class="text-slate-400 text-xs mt-1">{{ $jadwalTerpilih->mapel->nama_mapel }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 w-full">
                        <button onclick="actionSwipe({{ $siswa->id }}, 'alpa')"
                            class="bg-red-600/20 hover:bg-red-600 border border-red-500 text-red-400 hover:text-white py-3 rounded-xl font-bold text-xs transition-all duration-200">
                            ✕ ALPA
                        </button>
                        <button onclick="actionSwipe({{ $siswa->id }}, 'hadir')"
                            class="bg-emerald-600/20 hover:bg-emerald-600 border border-emerald-500 text-emerald-400 hover:text-white py-3 rounded-xl font-bold text-xs transition-all duration-200">
                            ✓ HADIR
                        </button>
                    </div>
                </div>
            @endforeach
        @endif

    </main>

    <footer class="bg-slate-800/50 text-center p-4 border-t border-slate-700 text-xs text-slate-500">
        SMK Industri Kreatif Ghama Caraka
    </footer>

    <script>
        let startX = 0; let currentX = 0; let activeCard = null;

        function initSwipe() {
            const cards = document.querySelectorAll('.swipe-card');
            if (cards.length === 0) return;
            activeCard = cards[0];

            activeCard.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; activeCard.style.transition = 'none'; });
            activeCard.addEventListener('touchmove', (e) => {
                currentX = e.touches[0].clientX;
                let moveX = currentX - startX;
                activeCard.style.transform = `translateX(${moveX}px) rotate(${moveX * 0.05}deg)`;
            });
            activeCard.addEventListener('touchend', () => {
                let moveX = currentX - startX;
                if (moveX > 120) { animateOut('right', 'hadir'); }
                else if (moveX < -120) { animateOut('left', 'alpa'); }
                else { activeCard.style.transition = 'transform 0.3s ease'; activeCard.style.transform = 'translateX(0) rotate(0)'; }
                startX = 0; currentX = 0;
            });
        }

        function animateOut(direction, status) {
            if (!activeCard) return;
            const siswaId = activeCard.getAttribute('data-siswa-id');
            const jadwalId = activeCard.getAttribute('data-jadwal-id');
            const flyX = direction === 'right' ? 500 : -500;

            activeCard.style.transition = 'transform 0.3s ease, opacity 0.3s ease';
            activeCard.style.transform = `translateX(${flyX}px) rotate(${flyX * 0.05}deg)`;
            activeCard.style.opacity = '0';

            sendDataToBackend(siswaId, jadwalId, status);

            setTimeout(() => {
                activeCard.remove();
                initSwipe();
                if (document.querySelectorAll('.swipe-card').length === 0) { window.location.reload(); }
            }, 300);
        }

        function actionSwipe(id, status) {
            activeCard = document.getElementById(`card-${id}`);
            animateOut(status === 'hadir' ? 'right' : 'left', status);
        }

        function sendDataToBackend(siswaId, jadwalId, status) {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch("{{ route('kelas.update') }}", {
                method: "POST",
                headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": token },
                body: JSON.stringify({ siswa_id: siswaId, jadwal_id: jadwalId, status: status })
            })
                .then(response => response.json())
                .then(data => console.log(data.message))
                .catch(error => console.error('Error:', error));
        }

        document.addEventListener('DOMContentLoaded', initSwipe);
    </script>
</body>

</html>