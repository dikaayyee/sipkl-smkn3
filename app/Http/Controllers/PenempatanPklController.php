<?php

namespace App\Http\Controllers;

use App\Models\PenempatanPkl;
use App\Models\Siswa;
use App\Models\TempatPkl;
use App\Models\Guru;
use Illuminate\Http\Request;

class PenempatanPklController extends Controller
{
    public function index()
    {
        $penempatan = PenempatanPkl::with(['siswa', 'tempat', 'guru'])->get();
        return view('admin.penempatan.index', compact('penempatan'));
    }

    public function create()
    {
        $siswa = Siswa::all();
        $tempat = TempatPkl::all();
        $guru = Guru::all();
        return view('admin.penempatan.create', compact('siswa', 'tempat', 'guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'tempat_pkl_id' => 'required',
            'guru_id' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:menunggu,aktif,selesai,batal'
        ]);

        PenempatanPkl::create($request->all());

        return redirect()->route('admin.penempatan.index')
            ->with('success', 'Data penempatan PKL berhasil ditambahkan!');
    }

    public function edit(PenempatanPkl $penempatan)
    {
        $siswa = Siswa::all();
        $tempat = TempatPkl::all();
        $guru = Guru::all();
        return view('admin.penempatan.edit', compact('penempatan', 'siswa', 'tempat', 'guru'));
    }

    public function update(Request $request, PenempatanPkl $penempatan)
    {
        $request->validate([
            'siswa_id' => 'required',
            'tempat_pkl_id' => 'required',
            'guru_id' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:menunggu,aktif,selesai,batal'
        ]);

        $penempatan->update($request->all());

        return redirect()->route('admin.penempatan.index')
            ->with('success', 'Data penempatan PKL berhasil diperbarui!');
    }

    public function destroy(PenempatanPkl $penempatan)
    {
        $penempatan->delete();
        return redirect()->route('admin.penempatan.index')
            ->with('success', 'Data penempatan PKL berhasil dihapus!');
    }
}
