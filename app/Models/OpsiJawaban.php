<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpsiJawaban extends Model
{
    protected $table = 'opsi_jawaban';

    protected $primaryKey = 'id_opsi';

    protected $fillable = ['id_soal', 'teks_opsi', 'is_benar'];

    protected $casts = ['is_benar' => 'boolean'];

    public function soal(): BelongsTo
    {
        return $this->belongsTo(Soal::class, 'id_soal', 'id_soal');
    }
}
