<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/** Profil milik sendiri: semua role (bendahara, mahasiswa, dosen) boleh mengganti fotonya. */
class ProfilController extends Controller
{
    public function show()
    {
        return view('profil', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'foto.image' => 'Berkas harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        auth()->user()->ubahFoto($request->file('foto'), $request->boolean('hapus_foto'));

        return redirect()->route('profil')->with('success', 'Foto profil diperbarui.');
    }
}
