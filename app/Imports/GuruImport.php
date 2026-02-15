<?php

namespace App\Imports;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class GuruImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    private $successCount = 0;
    private $failedCount = 0;
    private $errors = [];

    public function model(array $row)
    {
        try {

            // ==============================
            // VALIDASI KOLOM WAJIB
            // ==============================
            if (empty($row['nama']) || empty($row['nip'])) {
                $this->failedCount++;
                $this->errors[] = "Baris dengan Nama atau NIP kosong diabaikan";
                return null;
            }

            $nama    = trim($row['nama']);
            $nip     = trim($row['nip']);
            $email   = isset($row['email']) ? trim($row['email']) : null;
            $no_telp = isset($row['no_telp']) ? trim($row['no_telp']) : null;

            // Username pakai nama asli (boleh pakai spasi)
            $username = $nama;

            // ==============================
            // CEK DUPLIKAT NIP DI TABEL GURU
            // ==============================
            if (Guru::where('nip', $nip)->exists()) {
                $this->failedCount++;
                $this->errors[] = "NIP {$nip} sudah terdaftar";
                return null;
            }

            // ==============================
            // CEK DUPLIKAT USERNAME
            // ==============================
            if (User::where('username', $username)->exists()) {
                $this->failedCount++;
                $this->errors[] = "Username {$username} sudah digunakan";
                return null;
            }

            // ==============================
            // VALIDASI EMAIL (JIKA ADA)
            // ==============================
            if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->failedCount++;
                $this->errors[] = "Email '{$email}' untuk guru {$nama} tidak valid";
                return null;
            }

            // ==============================
            // BUAT USER (USERNAME = NAMA, PASSWORD = NIP)
            // ==============================
            $user = User::create([
                'name'     => $nama,
                'username' => $username,
                'password' => Hash::make($nip),
                'role'     => 'guru',
            ]);

            // ==============================
            // SIMPAN DATA GURU
            // ==============================
            $guru = new Guru([
                'user_id' => $user->id,
                'nama'    => $nama,
                'nip'     => $nip,
                'email'   => $email,
                'no_telp' => $no_telp,
                'foto'    => null,
            ]);

            $this->successCount++;
            return $guru;

        } catch (\Exception $e) {

            $this->failedCount++;
            $nip = $row['nip'] ?? 'unknown';
            $this->errors[] = "Error pada NIP {$nip}: " . $e->getMessage();
            return null;
        }
    }

    // ==============================
    // GETTER UNTUK REPORT
    // ==============================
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
