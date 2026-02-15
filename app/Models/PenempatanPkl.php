<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenempatanPkl extends Model
{
    use HasFactory;

    protected $table = 'penempatan_pkl';

    protected $fillable = [
        'siswa_id',
        'tempat_pkl_id',
        'guru_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'status'
    ];

    // Relasi ke tabel siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Relasi ke tabel tempat_pkl
    public function tempat()
    {
        return $this->belongsTo(TempatPkl::class, 'tempat_pkl_id');
    }

    // Relasi ke tabel guru
    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}
