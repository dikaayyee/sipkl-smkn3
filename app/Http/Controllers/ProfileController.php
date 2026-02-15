<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    /**
     * Update foto profil user (admin, guru, siswa)
     */
    public function updateFoto(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'foto' => 'required|image|mimes:jpeg,jpg,png|max:2048', // Max 2MB
        ], [
            'foto.required' => 'Foto harus diupload',
            'foto.image' => 'File harus berupa gambar',
            'foto.mimes' => 'Format foto harus jpeg, jpg, atau png',
            'foto.max' => 'Ukuran foto maksimal 2MB',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            $user = Auth::user();
            $role = $user->role;
            
            // Handle upload berdasarkan role
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                
                // Generate nama file unik
                $fileName = time() . '_' . $role . '_' . $user->id . '.' . $file->getClientOriginalExtension();
                
                // Tentukan folder penyimpanan berdasarkan role
                $folderPath = 'fotos/' . $role;
                
                // Simpan file
                $filePath = $file->storeAs($folderPath, $fileName, 'public');
                
                // Hapus foto lama jika ada
                if ($role === 'admin') {
                    if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                        Storage::disk('public')->delete($user->foto);
                    }
                    // Update foto di tabel users
                    $user->foto = $filePath;
                } elseif ($role === 'guru') {
                    $guru = $user->guru;
                    if ($guru) {
                        if ($guru->foto && Storage::disk('public')->exists($guru->foto)) {
                            Storage::disk('public')->delete($guru->foto);
                        }
                        // Update foto di tabel gurus
                        $guru->foto = $filePath;
                        $guru->save();
                    } else {
                        return response()->json([
                            'success' => false,
                            'message' => 'Data guru tidak ditemukan'
                        ], 404);
                    }
                    
                } elseif ($role === 'siswa') {
                    $siswa = $user->siswa;
                    if ($siswa) {
                        if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                            Storage::disk('public')->delete($siswa->foto);
                        }
                        // Update foto di tabel siswas
                        $siswa->foto = $filePath;
                        $siswa->save();
                    } else {
                        return response()->json([
                            'success' => false,
                            'message' => 'Data siswa tidak ditemukan'
                        ], 404);
                    }
                }
                
                return response()->json([
                    'success' => true,
                    'message' => 'Foto profil berhasil diperbarui',
                    'foto_url' => asset('storage/' . $filePath)
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada file yang diupload'
            ], 400);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}