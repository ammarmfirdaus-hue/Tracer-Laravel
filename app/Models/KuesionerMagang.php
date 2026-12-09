<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KuesionerMagang extends Model
{
    protected $table = 'tb_kuesioner_magang';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'id_kuesioner',
        'id_tempat_magang',
        'durasi_magang',
        'lokasi_magang',
        'manfaat_magang',
        'pelajaran_magang',
        'created_at',
    ];

    public function kuesioner(): BelongsTo
    {
        return $this->belongsTo(Kuesioner::class, 'id_kuesioner', 'id_kuesioner');
    }

    public function tempatMagang(): BelongsTo
    {
        return $this->belongsTo(TempatMagang::class, 'id_tempat_magang', 'id_tempat_magang');
    }
}
