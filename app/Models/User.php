<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * 🔗 Relasi ke tabel guru
     */
    public function guru()
    {
        return $this->hasOne(Guru::class);
    }

    /**
     * 🔗 Relasi ke tabel siswa (jika nanti dibutuhkan)
     */
   public function siswa()
{
    return $this->hasOne(Siswa::class, 'user_id');
}

}
