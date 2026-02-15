<?php

namespace App\Imports;

use App\Models\TempatPkl;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class TempatImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    private $successCount = 0;
    private $failedCount = 0;
    private $errors = [];

    public function model(array $row)
    {
        try {
            // Validasi kolom wajib
            if (empty($row['nama_tempat'])) {
                $this->failedCount++;
                $this->errors[] = "Baris dengan Nama Tempat kosong diabaikan";
                return null;
            }

            $namaTempat = trim($row['nama_tempat']);
            $alamat = isset($row['alamat']) ? trim($row['alamat']) : null;
            $kontak = isset($row['kontak']) ? trim($row['kontak']) : null;

            // Cek duplikat nama tempat
            if (TempatPkl::where('nama_tempat', $namaTempat)->exists()) {
                $this->failedCount++;
                $this->errors[] = "Tempat '{$namaTempat}' sudah terdaftar (duplikat)";
                return null;
            }

            // Validasi nomor kontak jika ada
            if ($kontak && !preg_match('/^[0-9+\-\(\)\s]+$/', $kontak)) {
                $this->failedCount++;
                $this->errors[] = "Nomor kontak '{$kontak}' untuk tempat '{$namaTempat}' tidak valid";
                return null;
            }

            // Simpan tempat PKL
            $tempat = new TempatPkl([
                'nama_tempat' => $namaTempat,
                'alamat' => $alamat,
                'kontak' => $kontak,
            ]);

            $this->successCount++;
            return $tempat;

        } catch (\Exception $e) {
            $this->failedCount++;
            $nama = $row['nama_tempat'] ?? 'unknown';
            $this->errors[] = "Error pada tempat '{$nama}': " . $e->getMessage();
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