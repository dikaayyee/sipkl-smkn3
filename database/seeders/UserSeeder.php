<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        // Guru
        User::create([
            'name' => 'Budi Santoso',
            'username' => 'Budi Santoso',
            'password' => Hash::make('19780909'),
            'role' => 'guru',
            'nip' => '19780909'
        ]);

        // Siswa
        User::create([
            'name' => 'Andi Saputra',
            'username' => 'Andi Saputra',
            'password' => Hash::make('1234567890'),
            'role' => 'siswa',
            'nisn' => '1234567890'
        ]);
    }
}
