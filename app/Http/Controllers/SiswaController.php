<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\User;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    /**
     * 🧾 Tampilkan semua siswa
     */
    public function index()
    {
        $siswas = Siswa::with('guru')->get();
        return view('admin.siswa.index', compact('siswas'));
    }

    /**
     * ➕ Form tambah siswa
     */
    public function create()
    {
        $gurus = Guru::all();
        return view('admin.siswa.create', compact('gurus'));
    }

    /**
     * 💾 Simpan data siswa + akun login + foto profil
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'nisn'     => 'required|string|max:20|unique:siswas,nisn',
            'kelas'    => 'required|string|max:50',
            'jurusan'  => 'required|string|max:100',
            'guru_id'  => 'nullable|exists:gurus,id',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload foto jika ada
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto-siswa', 'public');
        }

        // 1️⃣ Buat akun user otomatis
        $user = User::create([
            'name'     => $request->nama,
            'username' => $request->nama,
            'password' => Hash::make($request->nisn),
            'role'     => 'siswa',
        ]);

        // 2️⃣ Simpan data siswa
        Siswa::create([
            'nama'    => $request->nama,
            'nisn'    => $request->nisn,
            'kelas'   => $request->kelas,
            'jurusan' => $request->jurusan,
            'guru_id' => $request->guru_id,
            'user_id' => $user->id,
            'foto'    => $fotoPath,
        ]);

        return redirect()->route('siswa.index')
            ->with('success', '✅ Siswa berhasil ditambahkan dan akun login dibuat!');
    }

    /**
     * ✏️ Form edit siswa
     */
    public function edit(Siswa $siswa)
    {
        $gurus = Guru::all();
        return view('admin.siswa.edit', compact('siswa', 'gurus'));
    }

    /**
     * 🔄 Update data siswa + akun user + foto
     */
    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'nisn'     => 'required|string|max:20|unique:siswas,nisn,' . $siswa->id,
            'kelas'    => 'required|string|max:50',
            'jurusan'  => 'required|string|max:100',
            'guru_id'  => 'nullable|exists:gurus,id',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Jika upload foto baru
        if ($request->hasFile('foto')) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $siswa->foto = $request->file('foto')->store('foto-siswa', 'public');
        }

        // Update data siswa
        $siswa->update([
            'nama'    => $request->nama,
            'nisn'    => $request->nisn,
            'kelas'   => $request->kelas,
            'jurusan' => $request->jurusan,
            'guru_id' => $request->guru_id,
        ]);

        // Sinkron akun user
        if ($siswa->user_id) {
            User::where('id', $siswa->user_id)->update([
                'name'     => $request->nama,
                'username' => $request->nama,
                'password' => Hash::make($request->nisn),
            ]);
        }

        return redirect()->route('siswa.index')
            ->with('success', '✅ Data siswa berhasil diperbarui!');
    }

    /**
     * 🗑️ Hapus siswa + akun user + foto
     */
    public function destroy(Siswa $siswa)
    {
        // Hapus foto
        if ($siswa->foto) {
            Storage::disk('public')->delete($siswa->foto);
        }

        // Hapus akun user
        if ($siswa->user_id) {
            User::where('id', $siswa->user_id)->delete();
        }

        // Hapus data siswa
        $siswa->delete();

        return redirect()->route('siswa.index')
            ->with('success', '🗑️ Siswa, akun login, dan foto berhasil dihapus!');
    }
}
