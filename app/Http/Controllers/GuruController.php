<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    /**
     * 🧾 Tampilkan semua data guru
     */
    public function index()
    {
        $gurus = Guru::latest()->get();
        return view('admin.guru.index', compact('gurus'));
    }

    /**
     * ➕ Form tambah guru
     */
    public function create()
    {
        return view('admin.guru.create');
    }

    /**
     * 💾 Simpan data guru + buat akun login otomatis
     * username = nama
     * password = nip
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string|max:255',
            'nip'     => 'required|string|max:50|unique:gurus,nip',
            'email'   => 'nullable|email|max:255',
            'no_telp' => 'nullable|string|max:20',
            'foto'    => 'nullable|image|max:2048',
        ]);

        /* =============================
           1️⃣ BUAT USER LOGIN
        ============================== */
        $user = User::create([
            'name'     => $request->nama,
            'username' => $request->nama,
            'password' => Hash::make($request->nip),
            'role'     => 'guru',
        ]);

        /* =============================
           2️⃣ UPLOAD FOTO (JIKA ADA)
        ============================== */
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('guru', 'public');
        }

        /* =============================
           3️⃣ SIMPAN DATA GURU
        ============================== */
        Guru::create([
            'nama'    => $request->nama,
            'nip'     => $request->nip,
            'email'   => $request->email,
            'no_telp' => $request->no_telp,
            'foto'    => $fotoPath,
            'user_id' => $user->id,
        ]);

        return redirect()
            ->route('guru.index')
            ->with('success', '✅ Guru berhasil ditambahkan & akun login dibuat');
    }

    /**
     * ✏️ Form edit guru
     */
    public function edit(Guru $guru)
    {
        return view('admin.guru.edit', compact('guru'));
    }

    /**
     * 🔄 Update data guru + user + foto
     */
    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'nama'    => 'required|string|max:255',
            'nip'     => 'required|string|max:50|unique:gurus,nip,' . $guru->id,
            'email'   => 'nullable|email|max:255',
            'no_telp' => 'nullable|string|max:20',
            'foto'    => 'nullable|image|max:2048',
        ]);

        /* =============================
           1️⃣ HANDLE FOTO BARU
        ============================== */
        $fotoPath = $guru->foto;

        if ($request->hasFile('foto')) {
            // hapus foto lama
            if ($guru->foto) {
                Storage::disk('public')->delete($guru->foto);
            }

            $fotoPath = $request->file('foto')->store('guru', 'public');
        }

        /* =============================
           2️⃣ UPDATE DATA GURU
        ============================== */
        $guru->update([
            'nama'    => $request->nama,
            'nip'     => $request->nip,
            'email'   => $request->email,
            'no_telp' => $request->no_telp,
            'foto'    => $fotoPath,
        ]);

        /* =============================
           3️⃣ SINKRON USER LOGIN
        ============================== */
        if ($guru->user) {
            $guru->user->update([
                'name'     => $request->nama,
                'username' => $request->nama,
                'password' => Hash::make($request->nip),
            ]);
        }

        return redirect()
            ->route('guru.index')
            ->with('success', '✅ Data guru berhasil diperbarui');
    }

    /**
     * 🗑️ Hapus guru + user + foto
     */
    public function destroy(Guru $guru)
    {
        /* =============================
           1️⃣ HAPUS FOTO
        ============================== */
        if ($guru->foto) {
            Storage::disk('public')->delete($guru->foto);
        }

        /* =============================
           2️⃣ HAPUS USER LOGIN
        ============================== */
        if ($guru->user) {
            $guru->user->delete();
        }

        /* =============================
           3️⃣ HAPUS DATA GURU
        ============================== */
        $guru->delete();

        return redirect()
            ->route('guru.index')
            ->with('success', '🗑️ Guru & akun login berhasil dihapus');
    }
}
