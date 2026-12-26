<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $daftar = Mahasiswa::with('user')
            ->when($q, fn ($query) => $query->where('nim', 'like', "%{$q}%")
                ->orWhereHas('user', fn ($u) => $u->where('nama', 'like', "%{$q}%")))
            ->orderBy('nim')
            ->paginate(15)->withQueryString();

        return view('mahasiswa.index', compact('daftar', 'q'));
    }

    public function create()
    {
        return view('mahasiswa.form', ['mahasiswa' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|alpha_dash|unique:user,username',
            'password' => 'required|string|min:6',
            'nim' => 'required|string|max:20|unique:mahasiswa,nim',
            'kelas' => 'required|string|max:20',
            'phone' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        DB::transaction(function () use ($data, $request) {
            $user = User::create([
                'nama' => $data['nama'],
                'username' => $data['username'],
                'password' => $data['password'],
                'role' => 'mahasiswa',
            ]);
            $user->ubahFoto($request->file('foto'));
            Mahasiswa::create([
                'id_user' => $user->id_user,
                'nim' => $data['nim'],
                'kelas' => $data['kelas'],
                'phone' => $data['phone'] ?? null,
            ]);
        });

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load('user');

        return view('mahasiswa.form', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => ['required', 'string', 'max:50', 'alpha_dash',
                Rule::unique('user', 'username')->ignore($mahasiswa->id_user, 'id_user')],
            'password' => 'nullable|string|min:6',
            'nim' => ['required', 'string', 'max:20',
                Rule::unique('mahasiswa', 'nim')->ignore($mahasiswa->id_mahasiswa, 'id_mahasiswa')],
            'kelas' => 'required|string|max:20',
            'phone' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        DB::transaction(function () use ($data, $mahasiswa, $request) {
            $akun = ['nama' => $data['nama'], 'username' => $data['username']];
            if (! empty($data['password'])) {
                $akun['password'] = $data['password'];
            }
            $mahasiswa->user->update($akun);
            $mahasiswa->user->ubahFoto($request->file('foto'), $request->boolean('hapus_foto'));
            $mahasiswa->update([
                'nim' => $data['nim'],
                'kelas' => $data['kelas'],
                'phone' => $data['phone'] ?? null,
            ]);
        });

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        // Aturan integritas: mahasiswa yang sudah punya data pembayaran tidak boleh dihapus (RESTRICT)
        if ($mahasiswa->pembayaran()->exists()) {
            return back()->with('error', 'Mahasiswa ini sudah memiliki data pembayaran sehingga tidak bisa dihapus.');
        }

        DB::transaction(function () use ($mahasiswa) {
            $user = $mahasiswa->user;
            $user->ubahFoto(null, true); // bersihkan berkas foto
            $mahasiswa->delete();
            $user->delete();
        });

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil dihapus.');
    }
}
