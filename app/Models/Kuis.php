<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kuis extends Model
{
    public const KATEGORI = [
        'Matematika' => ['icon' => '🧮', 'warna' => 'indigo', 'deskripsi' => 'Bilangan, geometri, dan logika'],
        'IPA' => ['icon' => '🔬', 'warna' => 'emerald', 'deskripsi' => 'Sains, fisika, dan biologi'],
        'Bahasa Indonesia' => ['icon' => '📚', 'warna' => 'amber', 'deskripsi' => 'Literasi, grammar, dan sastra'],
        'Sejarah' => ['icon' => '🏛️', 'warna' => 'rose', 'deskripsi' => 'Perjalanan bangsa dan dunia'],
        'Geografi' => ['icon' => '🌍', 'warna' => 'sky', 'deskripsi' => 'Bumi, wilayah, dan lingkungan'],
        'Informatika' => ['icon' => '💻', 'warna' => 'violet', 'deskripsi' => 'Algoritma dan teknologi'],
    ];

    public const TINGKAT = ['Dasar', 'Menengah', 'Lanjutan'];

    protected $table = 'kuis';

    protected $primaryKey = 'id_kuis';

    protected $fillable = [
        'id_pengajar', 'judul_kuis', 'deskripsi', 'kategori',
        'tingkat', 'durasi_menit', 'icon',
    ];

    protected $casts = [
        'durasi_menit' => 'integer',
    ];

    public function pengajar(): BelongsTo
    {
        return $this->belongsTo(Pengajar::class, 'id_pengajar', 'id_pengajar');
    }

    public function soal(): HasMany
    {
        return $this->hasMany(Soal::class, 'id_kuis', 'id_kuis')->orderBy('urutan')->orderBy('id_soal');
    }

    public function hasilKuis(): HasMany
    {
        return $this->hasMany(HasilKuis::class, 'id_kuis', 'id_kuis');
    }

    public function totalBobot(): float
    {
        return (float) $this->soal()->sum('bobot_nilai');
    }

    /**
     * @return array{icon: string, warna: string, deskripsi: string}
     */
    public function infoKategori(): array
    {
        return self::KATEGORI[$this->kategori] ?? [
            'icon' => '🧠',
            'warna' => 'slate',
            'deskripsi' => 'Berbagai topik menarik',
        ];
    }
}
