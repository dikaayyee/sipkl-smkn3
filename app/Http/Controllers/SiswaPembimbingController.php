<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class SiswaPembimbingController extends Controller
{
    public function index()
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        // Ambil data siswa yang terhubung dengan user yang login
        $siswa = Siswa::with('guru')
            ->where('user_id', $user->id)
            ->first();

        if (!$siswa) {
            return redirect()->back()->with('error', 'Data siswa tidak ditemukan.');
        }

        // Ambil data guru pembimbing
        $guru = $siswa->guru;

        return view('siswa.pembimbing', compact('siswa', 'guru'));
    }
}
