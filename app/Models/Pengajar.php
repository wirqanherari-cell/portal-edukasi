<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengajar extends Authenticatable
{
    protected $table = 'pengajar';

    protected $primaryKey = 'id_pengajar';

    protected $fillable = ['nama', 'email', 'password'];

    protected $hidden = ['password'];

    protected $casts = ['password' => 'hashed'];

    public function materi(): HasMany
    {
        return $this->hasMany(Materi::class, 'id_pengajar', 'id_pengajar');
    }

    public function kuis(): HasMany
    {
        return $this->hasMany(Kuis::class, 'id_pengajar', 'id_pengajar');
    }
}
