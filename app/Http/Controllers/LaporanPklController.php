<?php

namespace App\Http\Controllers;

use App\Models\LaporanPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanPklController extends Controller
{
    // ============================================================
    // 🧾 ADMIN - GURU - SISWA: LIHAT DAFTAR LAPORAN
    // ============================================================
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'guru' && $user->guru) {
            // Guru hanya lihat laporan siswa bimbingannya
            $laporan = LaporanPkl::where('guru_id', $user->guru->id)
                ->with('siswa')
                ->latest()
                ->get();

            return view('guru.laporan.index', compact('laporan'));
        }

        if ($user->role === 'siswa' && $user->siswa) {
            // Siswa hanya lihat laporan miliknya
            $laporan = LaporanPkl::where('siswa_id', $user->siswa->id)
                ->latest()
                ->get();

            return view('siswa.laporan.index', compact('laporan'));
        }

        // Admin bisa lihat semua laporan
        $laporan = LaporanPkl::with(['siswa', 'guru'])->latest()->get();
        return view('admin.laporan.index', compact('laporan'));
    }

    // ============================================================
    // 🎓 SISWA: FORM TAMBAH LAPORAN
    // ============================================================
    public function create()
    {
        return view('siswa.laporan.create');
    }

    // ============================================================
    // 🎓 SISWA: SIMPAN LAPORAN BARU
    // ============================================================
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'mulai_pukul' => 'required',
            'selesai_pukul' => 'required',
            'kegiatan' => 'required|string|max:255',
            'foto_kegiatan' => 'nullable|image|max:2048',
        ]);

        $user = Auth::user();

        if (!$user->siswa) {
            return back()->with('error', 'Data siswa tidak ditemukan untuk akun ini.');
        }

        $path = $request->hasFile('foto_kegiatan')
            ? $request->file('foto_kegiatan')->store('laporan_foto', 'public')
            : null;

        LaporanPkl::create([
            'siswa_id' => $user->siswa->id,
            'guru_id' => $user->siswa->guru_id,
            'tanggal' => $request->tanggal,
            'mulai_pukul' => $request->mulai_pukul,
            'selesai_pukul' => $request->selesai_pukul,
            'kegiatan' => $request->kegiatan,
            'foto_kegiatan' => $path,
            'status' => 'menunggu',
        ]);

        return redirect()->route('siswa.laporan.index')->with('success', '✅ Laporan berhasil dikirim dan menunggu validasi.');
    }

    // ============================================================
    // 🎓 SISWA: FORM EDIT LAPORAN
    // ============================================================
    public function edit(LaporanPkl $laporan)
    {
        $user = Auth::user();

        // Cek kepemilikan laporan
        if ($user->role === 'siswa' && $laporan->siswa_id !== $user->siswa->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengedit laporan ini.');
        }

        // Cek status laporan - tidak bisa edit jika sudah divalidasi atau ditolak
        if (in_array($laporan->status, ['divalidasi', 'ditolak'])) {
            return redirect()
                ->route('siswa.laporan.index')
                ->with('error', '⚠️ Laporan yang sudah divalidasi atau ditolak tidak dapat diedit.');
        }

        return view('siswa.laporan.edit', compact('laporan'));
    }

    // ============================================================
    // 🎓 SISWA: UPDATE LAPORAN
    // ============================================================
    public function update(Request $request, LaporanPkl $laporan)
    {
        $user = Auth::user();

        // Cek kepemilikan laporan
        if ($user->role === 'siswa' && $laporan->siswa_id !== $user->siswa->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengedit laporan ini.');
        }

        // Cek status laporan - tidak bisa edit jika sudah divalidasi atau ditolak
        if (in_array($laporan->status, ['divalidasi', 'ditolak'])) {
            return redirect()
                ->route('siswa.laporan.index')
                ->with('error', '⚠️ Laporan yang sudah divalidasi atau ditolak tidak dapat diedit.');
        }

        $request->validate([
            'tanggal' => 'required|date',
            'mulai_pukul' => 'required',
            'selesai_pukul' => 'required',
            'kegiatan' => 'required|string|max:255',
            'foto_kegiatan' => 'nullable|image|max:2048',
        ]);

        $data = [
            'tanggal' => $request->tanggal,
            'mulai_pukul' => $request->mulai_pukul,
            'selesai_pukul' => $request->selesai_pukul,
            'kegiatan' => $request->kegiatan,
        ];

        // Handle upload foto baru
        if ($request->hasFile('foto_kegiatan')) {
            // Hapus foto lama jika ada
            if ($laporan->foto_kegiatan) {
                Storage::disk('public')->delete($laporan->foto_kegiatan);
            }
            
            $data['foto_kegiatan'] = $request->file('foto_kegiatan')->store('laporan_foto', 'public');
        }

        $laporan->update($data);

        return redirect()
            ->route('siswa.laporan.index')
            ->with('success', '✅ Laporan berhasil diperbarui.');
    }

    // ============================================================
    // 🎓 SISWA: HAPUS LAPORAN
    // ============================================================
    public function destroy(LaporanPkl $laporan)
    {
        $user = Auth::user();

        // Cek kepemilikan untuk siswa
        if ($user->role === 'siswa' && $laporan->siswa_id !== $user->siswa->id) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus laporan ini.');
        }

        // Tidak bisa hapus jika sudah divalidasi (opsional, sesuaikan kebutuhan)
        if ($laporan->status === 'divalidasi' && $user->role === 'siswa') {
            return redirect()
                ->route('siswa.laporan.index')
                ->with('error', '⚠️ Laporan yang sudah divalidasi tidak dapat dihapus.');
        }

        if ($laporan->foto_kegiatan) {
            Storage::disk('public')->delete($laporan->foto_kegiatan);
        }

        $laporan->delete();

        $route = $user->role === 'admin' ? 'admin.laporan.index' : 'siswa.laporan.index';

        return redirect()->route($route)->with('success', '🗑️ Laporan berhasil dihapus.');
    }

    // ============================================================
    // 🧑‍🏫 GURU & 👑 ADMIN: VALIDASI / TOLAK LAPORAN
    // ============================================================
    public function validasi(Request $request, LaporanPkl $laporan)
    {
        $user = Auth::user();

        if (!in_array($user->role, ['guru', 'admin'])) {
            abort(403, 'Anda tidak memiliki izin untuk memvalidasi laporan.');
        }

        if ($user->role === 'guru' && $laporan->guru_id !== $user->guru->id) {
            abort(403, 'Laporan ini bukan milik siswa bimbingan Anda.');
        }

        $request->validate([
            'status' => 'required|in:divalidasi,ditolak',
        ]);

        $laporan->update([
            'status' => $request->status,
        ]);

        $route = $user->role === 'admin' ? 'admin.laporan.index' : 'guru.laporan.index';
        return redirect()->route($route)->with('success', '✅ Status laporan berhasil diperbarui.');
    }
}