<?php

namespace App\Imports;

use App\Models\PenempatanPkl;
use App\Models\Siswa;
use App\Models\TempatPkl;
use App\Models\Guru;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Carbon\Carbon;

class PenempatanImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    private $successCount = 0;
    private $failedCount = 0;
    private $errors = [];

    public function model(array $row)
    {
        try {
            // Validasi kolom wajib
            if (empty($row['nisn']) || empty($row['nama_tempat'])) {
                $this->failedCount++;
                $this->errors[] = "Baris dengan NISN atau Nama Tempat kosong diabaikan";
                return null;
            }

            $nisn = trim($row['nisn']);
            $namaTempat = trim($row['nama_tempat']);
            $nipGuru = isset($row['nip_guru']) ? trim($row['nip_guru']) : null;

            // Cari siswa berdasarkan NISN
            $siswa = Siswa::where('nisn', $nisn)->first();
            if (!$siswa) {
                $this->failedCount++;
                $this->errors[] = "Siswa dengan NISN {$nisn} tidak ditemukan";
                return null;
            }

            // Cari tempat PKL berdasarkan nama
            $tempat = TempatPkl::where('nama_tempat', 'LIKE', '%' . $namaTempat . '%')->first();
            if (!$tempat) {
                $this->failedCount++;
                $this->errors[] = "Tempat PKL '{$namaTempat}' tidak ditemukan";
                return null;
            }

            // Cek apakah siswa sudah punya penempatan
            if (PenempatanPkl::where('siswa_id', $siswa->id)->exists()) {
                $this->failedCount++;
                $this->errors[] = "Siswa {$siswa->nama} (NISN: {$nisn}) sudah memiliki penempatan";
                return null;
            }

            // Cari guru berdasarkan NIP (opsional)
            $guruId = null;
            if ($nipGuru) {
                $guru = Guru::where('nip', $nipGuru)->first();
                if ($guru) {
                    $guruId = $guru->id;
                } else {
                    $this->errors[] = "Guru dengan NIP {$nipGuru} tidak ditemukan (penempatan tetap dibuat tanpa guru)";
                }
            }

            // Format tanggal
            $tanggalMulai = null;
            $tanggalSelesai = null;

            try {
                if (!empty($row['tanggal_mulai'])) {
                    $tanggalMulai = Carbon::parse($row['tanggal_mulai'])->format('Y-m-d');
                }

                if (!empty($row['tanggal_selesai'])) {
                    $tanggalSelesai = Carbon::parse($row['tanggal_selesai'])->format('Y-m-d');
                }

                // Validasi tanggal selesai harus lebih besar dari tanggal mulai
                if ($tanggalMulai && $tanggalSelesai && $tanggalSelesai < $tanggalMulai) {
                    $this->failedCount++;
                    $this->errors[] = "Tanggal selesai tidak boleh lebih kecil dari tanggal mulai untuk siswa {$siswa->nama}";
                    return null;
                }
            } catch (\Exception $e) {
                $this->failedCount++;
                $this->errors[] = "Format tanggal tidak valid untuk siswa {$siswa->nama}. Gunakan format YYYY-MM-DD";
                return null;
            }

            // Status default
            $status = !empty($row['status']) ? strtolower(trim($row['status'])) : 'menunggu';
            
            // Validasi status
            if (!in_array($status, ['aktif', 'selesai', 'menunggu'])) {
                $status = 'menunggu';
            }

            // Simpan penempatan
            $penempatan = new PenempatanPkl([
                'siswa_id' => $siswa->id,
                'tempat_pkl_id' => $tempat->id,
                'guru_id' => $guruId,
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
                'status' => $status,
            ]);

            $this->successCount++;
            return $penempatan;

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