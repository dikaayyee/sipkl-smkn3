<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'gurus';

    protected $fillable = [
        'nama',
        'nip',
        'email',
        'no_telp',
        'foto',
        'user_id',
    ];

    /**
     * 🔗 Relasi ke tabel users (setiap guru punya 1 user)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 🔗 Relasi ke penempatan PKL
     */
    public function penempatan()
    {
        return $this->hasMany(PenempatanPkl::class);
    }
}
