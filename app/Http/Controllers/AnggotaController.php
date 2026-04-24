<?php

namespace App\Http\Controllers;

use App\Models\User; // 1. Menggunakan Model User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    // 1. Menampilkan Daftar User (Mengambil dari tabel users)
    public function index()
    {
        $anggotas = User::latest()->get(); 
        return view('admin.anggota_index', compact('anggotas'));
    }

    // 2. Menyimpan Data User Baru LANGSUNG ke tabel Users
    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email', // Cek unik di tabel users
            'password' => 'required|min:8',
            'role'     => 'required',
        ]);

        // Simpan data ke tabel users
        User::create([
            'name'     => $request->nama, // kolom di tabel users biasanya 'name'
            'email'    => $request->email,
            'password' => Hash::make($request->password), 
            'role'     => $request->role,
        ]);

        return redirect()->route('anggota.index')->with('success', 'User berhasil ditambahkan ke tabel users!');
    }

    // 3. Menampilkan Form Edit
    public function edit($id)
    {
        $anggota = User::findOrFail($id);
        return view('admin.anggota_edit', compact('anggota'));
    }

    // 4. Memperbarui Data User di tabel users
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'  => 'required',
            'email' => 'required|email|unique:users,email,'.$id,
            'role'  => 'required',
        ]);

        $user = User::findOrFail($id);
        
        $data = [
            'name'  => $request->nama,
            'email' => $request->email,
            'role'  => $request->role,
        ];

        // Update password hanya jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('anggota.index')->with('success', 'Data user di tabel users berhasil diperbarui!');
    }

    // 5. Menghapus User dari tabel users
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('anggota.index')->with('success', 'User berhasil dihapus dari tabel users!');
    }
}