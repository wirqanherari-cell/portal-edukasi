<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Materi extends Model
{
    protected $table = 'materi';

    protected $primaryKey = 'id_materi';

    protected $fillable = [
        'id_pengajar', 'judul', 'deskripsi', 'kategori',
        'isi', 'durasi_baca', 'icon',
    ];

    protected $casts = [
        'durasi_baca' => 'integer',
    ];

    public function pengajar(): BelongsTo
    {
        return $this->belongsTo(Pengajar::class, 'id_pengajar', 'id_pengajar');
    }
}
