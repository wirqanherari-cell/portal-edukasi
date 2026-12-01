<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Soal extends Model
{
    protected $table = 'soal';

    protected $primaryKey = 'id_soal';

    protected $fillable = [
        'id_kuis', 'pertanyaan', 'jenis_soal', 'bobot_nilai', 'penjelasan', 'urutan',
    ];

    protected $casts = [
        'bobot_nilai' => 'decimal:2',
        'urutan' => 'integer',
    ];

    public function kuis(): BelongsTo
    {
        return $this->belongsTo(Kuis::class, 'id_kuis', 'id_kuis');
    }

    public function opsiJawaban(): HasMany
    {
        return $this->hasMany(OpsiJawaban::class, 'id_soal', 'id_soal')->orderBy('id_opsi');
    }

    public function jawabanSiswa(): HasMany
    {
        return $this->hasMany(JawabanSiswa::class, 'id_soal', 'id_soal');
    }

    public function isPg(): bool
    {
        return $this->jenis_soal === 'PG';
    }
}
