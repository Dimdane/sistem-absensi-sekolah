<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswas = Siswa::latest()->get(); 
        return view('siswa.index', compact('siswas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('siswa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi inputan form
        $request->validate([
            'nis' => 'required|unique:siswa,nis|max:20',
            'nama_lengkap' => 'required|string|max:255',
            'kelas' => 'required|string|max:10',
            'jurusan' => 'nullable|string|max:50',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp_ortu' => 'required|string|max:20',
        ], [
            'nis.unique' => 'NIS ini sudah terdaftar di sistem!',
        ]);

        // 2. Simpan ke database
        Siswa::create($request->all());

        // 3. Kembalikan ke halaman index dengan pesan sukses
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswa.edit', compact('siswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nis' => 'required|max:20|unique:siswa,nis,' . $siswa->id, // Abaikan pengecekan unik untuk dirinya sendiri
            'nama_lengkap' => 'required|string|max:255',
            'kelas' => 'required|string|max:10',
            'jurusan' => 'nullable|string|max:50',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp_ortu' => 'required|string|max:20',
        ]);

        $siswa->update($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus!');
    }
}
