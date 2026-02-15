<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\User;
use App\Models\Guru;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class SiswaImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    private $successCount = 0;
    private $failedCount = 0;
    private $errors = [];

    public function model(array $row)
    {
        try {
            // Validasi kolom wajib
            if (empty($row['nama']) || empty($row['nisn'])) {
                $this->failedCount++;
                $this->errors[] = "Baris dengan Nama atau NISN kosong diabaikan";
                return null;
            }

            $nama = trim($row['nama']);
            $nisn = trim($row['nisn']);
            $kelas = isset($row['kelas']) ? trim($row['kelas']) : null;
            $jurusan = isset($row['jurusan']) ? trim($row['jurusan']) : null;
            $namaGuru = isset($row['guru_pembimbing']) ? trim($row['guru_pembimbing']) : null;

            // Cek duplikat NISN
            if (Siswa::where('nisn', $nisn)->exists()) {
                $this->failedCount++;
                $this->errors[] = "NISN {$nisn} sudah terdaftar (duplikat)";
                return null;
            }

            // Cari guru berdasarkan nama
            $guruId = null;
            if ($namaGuru) {
                $guru = Guru::where('nama', 'LIKE', '%' . $namaGuru . '%')->first();
                if ($guru) {
                    $guruId = $guru->id;
                } else {
                    $this->errors[] = "Guru '{$namaGuru}' tidak ditemukan untuk siswa {$nama}";
                }
            }

            // Buat atau ambil user
            $user = User::firstOrCreate(
                ['username' => $nama],
                [
                    'name' => $nama,
                    'password' => Hash::make($nisn),
                    'role' => 'siswa',
                ]
            );

            // Simpan siswa
            $siswa = new Siswa([
                'user_id' => $user->id,
                'nama' => $nama,
                'nisn' => $nisn,
                'kelas' => $kelas,
                'jurusan' => $jurusan,
                'guru_id' => $guruId,
                'foto' => null,
            ]);

            $this->successCount++;
            return $siswa;

        } catch (\Exception $e) {
            $this->failedCount++;
            $nisn = $row['nisn'] ?? 'unknown';
            $this->errors[] = "Error pada NISN {$nisn}: " . $e->getMessage();
            return null;
        }
    }

    public function getSuccessCount()
    {
        return $this->successCount;
    }

    public function getFailedCount()
    {
        return $this->failedCount;
    }

    public function getErrors()
    {
        return $this->errors;
    }
}