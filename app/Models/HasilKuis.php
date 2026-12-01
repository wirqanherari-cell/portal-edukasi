<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class HasilKuis extends Model
{
    public const STATUS_BERLANGSUNG = 'Sedang Mengerjakan';

    public const STATUS_MENUNGGU = 'Menunggu Koreksi';

    public const STATUS_SELESAI = 'Selesai';

    protected $table = 'hasil_kuis';

    protected $primaryKey = 'id_hasil';

    protected $fillable = [
        'id_siswa', 'id_kuis', 'nama_peserta', 'total_nilai',
        'benar_count', 'salah_count', 'status', 'selesai_at',
    ];

    protected $casts = [
        'total_nilai' => 'decimal:2',
        'selesai_at' => 'datetime',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function kuis(): BelongsTo
    {
        return $this->belongsTo(Kuis::class, 'id_kuis', 'id_kuis');
    }

    public function jawaban(): HasMany
    {
        return $this->hasMany(JawabanSiswa::class, 'id_hasil', 'id_hasil')->with('soal', 'opsi');
    }

    public function batasWaktu(): Carbon
    {
        return $this->created_at->copy()->addMinutes($this->kuis->durasi_menit);
    }

    public function sisaDetik(): int
    {
        return max(0, $this->batasWaktu()->getTimestamp() - now()->getTimestamp());
    }
}
