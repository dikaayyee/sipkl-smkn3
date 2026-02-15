<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswas';

    protected $fillable = [
        'nama',
        'nisn',
        'kelas',
        'jurusan',
        'foto',
        'guru_id',
        'user_id', // penting supaya user bisa dikaitkan
    ];

    /**
     * 🔗 Relasi ke model User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 🔗 Relasi ke model Guru (pembimbing)
     */
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }
    public function laporan()
{
    return $this->hasMany(LaporanPkl::class);
}
}
