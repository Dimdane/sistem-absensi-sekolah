<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
                        @csrf
                        @method('PUT') <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nomor Induk Siswa (NIS)</label>
                                <input type="text" name="nis" value="{{ old('nis', $siswa->nis) }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('nis') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap"
                                    value="{{ old('nama_lengkap', $siswa->nama_lengkap) }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tingkat Kelas</label>
                                <select name="kelas" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="VII" {{ $siswa->kelas == 'VII' ? 'selected' : '' }}>VII</option>
                                    <option value="VIII" {{ $siswa->kelas == 'VIII' ? 'selected' : '' }}>VIII</option>
                                    <option value="IX" {{ $siswa->kelas == 'IX' ? 'selected' : '' }}>IX</option>
                                    <option value="X" {{ $siswa->kelas == 'X' ? 'selected' : '' }}>X</option>
                                    <option value="XI" {{ $siswa->kelas == 'XI' ? 'selected' : '' }}>XI</option>
                                    <option value="XII" {{ $siswa->kelas == 'XII' ? 'selected' : '' }}>XII</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Program / Jurusan</label>
                                <select name="jurusan"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="" {{ $siswa->jurusan == '' ? 'selected' : '' }}>-- Tidak Ada --
                                    </option>
                                    <option value="PPLG" {{ $siswa->jurusan == 'PPLG' ? 'selected' : '' }}>Pengembangan
                                        Perangkat Lunak dan Gim (PPLG)</option>
                                    <option value="RPL" {{ $siswa->jurusan == 'RPL' ? 'selected' : '' }}>Rekayasa
                                        Perangkat Lunak (RPL)</option>
                                    <option value="PSPT" {{ $siswa->jurusan == 'PSPT' ? 'selected' : '' }}>Broadcasting /
                                        PSPT</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                                <select name="jenis_kelamin" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="L" {{ $siswa->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki
                                    </option>
                                    <option value="P" {{ $siswa->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">No. HP Orang Tua
                                    (WhatsApp)</label>
                                <input type="text" name="no_hp_ortu" value="{{ old('no_hp_ortu', $siswa->no_hp_ortu) }}"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                        </div>

                        <div class="mt-8 flex justify-end">
                            <a href="{{ route('siswa.index') }}"
                                class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-md mr-2">Batal</a>
                            <button type="submit"
                                class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-6 rounded-md">Simpan
                                Perubahan</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>