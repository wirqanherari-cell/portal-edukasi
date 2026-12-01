<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JawabanSiswa extends Model
{
    protected $table = 'jawaban_siswa';

    protected $primaryKey = 'id_jawaban';

    protected $fillable = [
        'id_hasil', 'id_siswa', 'id_soal', 'id_opsi', 'jawaban_open',
        'is_benar', 'skor_didapat', 'catatan_pengajar',
    ];

    protected $casts = [
        'is_benar' => 'boolean',
        'skor_didapat' => 'decimal:2',
    ];

    public function hasil(): BelongsTo
    {
        return $this->belongsTo(HasilKuis::class, 'id_hasil', 'id_hasil');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function soal(): BelongsTo
    {
        return $this->belongsTo(Soal::class, 'id_soal', 'id_soal');
    }

    public function opsi(): BelongsTo
    {
        return $this->belongsTo(OpsiJawaban::class, 'id_opsi', 'id_opsi');
    }

    public function sudahDikoreksi(): bool
    {
        return ! is_null($this->skor_didapat);
    }
}
