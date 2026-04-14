<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    //
    // app/Http/Controllers/ProfileController.php
    public function index() {

    // Mengambil data user yang sedang login
            $user = Auth::user();

            // Cek jika user tidak login, arahkan ke halaman login
            if (!$user) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
        return view('Menu Profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // 1. Validasi Input
        $request->validate([
            'name'          => 'required|string|max:255',
            'no_telpon'     => 'nullable|numeric',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'alamat'        => 'nullable|string',
        ]);

        // 2. Update Data User
        // Pastikan kolom ini sudah ada di migration tabel users Anda
        $user->update([
            'name'          => $request->name,
            'no_telpon'     => $request->no_telpon,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat'        => $request->alamat,
        ]);

        // 3. Redirect kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}
