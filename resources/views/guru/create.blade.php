<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Data Guru & Akun Login') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="mb-6 p-4 bg-blue-50 text-blue-800 rounded-md text-sm">
                        <strong>Info:</strong> Menambahkan data di bawah ini akan otomatis membuatkan akun aplikasi
                        untuk guru tersebut dengan password bawaan: <b>password123</b>
                    </div>

                    <form action="{{ route('guru.store') }}" method="POST">
                        @csrf

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">NIP / NUPTK (Opsional)</label>
                                <input type="text" name="nip" value="{{ old('nip') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('nip') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Lengkap Guru (beserta
                                    Gelar)</label>
                                <input type="text" name="nama_guru" value="{{ old('nama_guru') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Alamat Email (Untuk Login
                                    Aplikasi)</label>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                    placeholder="contoh: guru@sekolah.com"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="mt-8 flex justify-end">
                            <a href="{{ route('guru.index') }}"
                                class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-md mr-2">Batal</a>
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-md">Simpan &
                                Buat Akun</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>