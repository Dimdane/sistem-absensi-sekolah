<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 shadow-sm rounded-r-lg" role="alert">
                    <p class="font-bold">Akses Ditolak</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif
            @if(Auth::user()->role === 'admin')
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-bold text-blue-600 mb-2">Selamat Datang, Administrator!</h3>
                        <p class="text-sm text-gray-600">Gunakan menu navigasi di atas untuk mengelola data master siswa,
                            guru, dan jadwal pelajaran.</p>
                    </div>
                </div>
            @endif

            @if(Auth::user()->role === 'guru')
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 border-l-4 border-emerald-500">
                    <div class="p-6 text-gray-900 flex flex-col md:flex-row justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold text-emerald-600 mb-1">Selamat Datang, {{ Auth::user()->name }}
                            </h3>
                            <p class="text-sm text-gray-600">Waktunya mengajar! Silakan buka panel presensi untuk
                                memvalidasi kehadiran siswa di kelas Anda hari ini.</p>
                        </div>
                        <div class="mt-4 md:mt-0">
                            <a href="{{ route('kelas.index') }}"
                                class="inline-flex items-center px-6 py-3 bg-emerald-600 border border-transparent rounded-full font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 focus:bg-emerald-700 active:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z">
                                    </path>
                                </svg>
                                Buka Panel Absensi Kelas
                            </a>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>