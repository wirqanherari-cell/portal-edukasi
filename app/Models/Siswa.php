<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Siswa extends Authenticatable
{
    protected $table = 'siswa';

    protected $primaryKey = 'id_siswa';

    protected $fillable = ['nama', 'email', 'password'];

    protected $hidden = ['password'];

    protected $casts = ['password' => 'hashed'];

    public function jawaban(): HasMany
    {
        return $this->hasMany(JawabanSiswa::class, 'id_siswa', 'id_siswa');
    }

    public function hasilKuis(): HasMany
    {
        return $this->hasMany(HasilKuis::class, 'id_siswa', 'id_siswa');
    }
}
