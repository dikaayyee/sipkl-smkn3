<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanPkl extends Model
{
    use HasFactory;

    protected $table = 'laporan_pkl';

    protected $fillable = [
        'siswa_id',
        'guru_id',
        'tanggal',
        'mulai_pukul',
        'selesai_pukul',
        'kegiatan',
        'foto_kegiatan',
        'status',
        'catatan',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}
