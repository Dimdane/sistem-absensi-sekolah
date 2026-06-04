<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil data guru beserta data akun user-nya
        $gurus = Guru::with('user')->latest()->get();
        return view('guru.index', compact('gurus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('guru.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // 1. Validasi input
        $request->validate([
            'nip' => 'nullable|string|unique:guru,nip|max:30',
            'nama_guru' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
        ]);

        // 2. Buat akun User otomatis untuk guru (Password default: password123)
        $user = User::create([
            'name' => $request->nama_guru,
            'email' => $request->email,
            'password' => Hash::make('password123'),
            'role' => 'guru',
        ]);

        // 3. Simpan data spesifik Guru yang terhubung ke User tadi
        Guru::create([
            'user_id' => $user->id,
            'nip' => $request->nip,
            'nama_guru' => $request->nama_guru,
        ]);

        return redirect()->route('guru.index')->with('success', 'Data Guru berhasil ditambahkan! Akun login telah otomatis dibuat dengan password: password123');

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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $guru = Guru::findOrFail($id);
        
        // Hapus akun User-nya juga (data Guru akan ikut terhapus karena on delete cascade di database)
        $user = User::findOrFail($guru->user_id);
        $user->delete();

        return redirect()->route('guru.index')->with('success', 'Data Guru beserta akun login-nya berhasil dihapus!');
    }
}
