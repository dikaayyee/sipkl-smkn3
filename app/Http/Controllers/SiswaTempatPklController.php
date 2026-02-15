<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PenempatanPkl;
use Illuminate\Support\Facades\Auth;

class SiswaTempatPklController extends Controller
{
    /**
     * 🏫 Tampilkan tempat PKL milik siswa yang sedang login
     */
    public function index()
    {
        $siswa = Auth::user()->siswa; // ambil data siswa dari akun login

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Data siswa tidak ditemukan.');
        }

        // Ambil penempatan PKL untuk siswa ini (relasi dengan tempat & guru)
        $penempatan = PenempatanPkl::with(['tempat', 'guru'])
            ->where('siswa_id', $siswa->id)
            ->first();

        return view('siswa.tempatpkl', compact('penempatan'));
    }
}
