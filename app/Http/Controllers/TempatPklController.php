<?php

namespace App\Http\Controllers;

use App\Models\TempatPkl;
use Illuminate\Http\Request;

class TempatPklController extends Controller
{
    public function index()
    {
        $tempat = TempatPkl::all();
        return view('admin.tempat.index', compact('tempat'));
    }

    public function create()
    {
        return view('admin.tempat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_tempat' => 'required',
            'alamat' => 'required',
            'kontak' => 'nullable|string|max:255'
        ]);

        TempatPkl::create($request->all());
        return redirect()->route('tempat.index')->with('success', 'Data tempat PKL berhasil ditambahkan!');
    }

    public function edit(TempatPkl $tempat)
    {
        return view('admin.tempat.edit', compact('tempat'));
    }

    public function update(Request $request, TempatPkl $tempat)
    {
        $request->validate([
            'nama_tempat' => 'required',
            'alamat' => 'required',
            'kontak' => 'nullable|string|max:255'
        ]);

        $tempat->update($request->all());
        return redirect()->route('tempat.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(TempatPkl $tempat)
    {
        $tempat->delete();
        return redirect()->route('tempat.index')->with('success', 'Data berhasil dihapus!');
    }
}