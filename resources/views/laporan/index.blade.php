<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rekapitulasi Kehadiran Kelas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-lg shadow-sm mb-6 border border-gray-100">
                <form method="GET" action="{{ route('laporan.index') }}"
                    class="flex flex-col md:flex-row items-end gap-4">

                    <div class="w-full md:w-1/4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Tanggal</label>
                        <input type="date" name="tanggal" value="{{ $tanggalCari }}"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 h-[42px]">
                    </div>

                    <div class="w-full md:w-1/4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Filter Kelas (Opsional)</label>
                        <input type="text" name="kelas" value="{{ $kelasCari }}" placeholder="Contoh: VII, XI RPL 1"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 h-[42px]">
                    </div>

                    <div class="w-full md:w-2/4 flex flex-col sm:flex-row gap-2">
                        <button type="submit"
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md shadow-sm transition duration-150 h-[42px] whitespace-nowrap">
                            Tampilkan Data
                        </button>

                        <a href="{{ route('laporan.index') }}"
                            class="flex-1 flex items-center justify-center bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-4 rounded-md shadow-sm transition duration-150 h-[42px] whitespace-nowrap">
                            Reset
                        </a>

                        <a href="{{ route('laporan.cetak', ['tanggal' => $tanggalCari, 'kelas' => $kelasCari]) }}"
                            target="_blank"
                            class="flex-1 flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-4 rounded-md shadow-sm transition duration-150 h-[42px] whitespace-nowrap gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                                </path>
                            </svg>
                            Cetak / PDF
                        </a>
                    </div>

                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">

                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-3">Waktu Input</th>
                                <th class="px-6 py-3">Nama Siswa</th>
                                <th class="px-6 py-3">Kelas</th>
                                <th class="px-6 py-3">Mata Pelajaran</th>
                                <th class="px-6 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($laporans as $laporan)
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-6 py-4 font-mono text-xs">{{ $laporan->waktu_swipe }}</td>
                                    <td class="px-6 py-4 font-bold text-gray-800">{{ $laporan->siswa->nama_lengkap ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4">{{ $laporan->siswa->kelas ?? '-' }}</td>
                                    <td class="px-6 py-4 text-indigo-600">
                                        {{ $laporan->jadwal->mapel->nama_mapel ?? '-' }}<br>
                                        <span class="text-xs text-gray-400">Guru:
                                            {{ $laporan->jadwal->guru->nama_guru ?? '-' }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($laporan->status_kehadiran === 'hadir')
                                            <span
                                                class="bg-emerald-100 text-emerald-800 text-xs font-semibold px-2.5 py-0.5 rounded-full border border-emerald-300">Hadir</span>
                                        @else
                                            <span
                                                class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded-full border border-red-300">Alpa</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                            </path>
                                        </svg>
                                        Tidak ada data absensi pada tanggal atau kelas yang dipilih.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>