<?php

namespace App\Http\Controllers;

use App\Models\PenempatanPkl;
use Illuminate\Support\Facades\Auth;

class SiswaBimbinganController extends Controller
{
    public function index()
    {
        // Ambil data penempatan PKL berdasarkan guru yang login
        $guruId = Auth::user()->guru->id; // pastikan relasi user → guru sudah ada
        $bimbingan = PenempatanPkl::with(['siswa', 'tempat'])
            ->where('guru_id', $guruId)
            ->get();

        return view('guru.bimbingan', compact('bimbingan'));
    }
}
