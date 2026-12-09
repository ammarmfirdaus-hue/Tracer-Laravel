<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KuesionerWirausaha extends Model
{
    protected $table = 'tb_kuesioner_wirausaha';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'id_kuesioner',
        'jenis_usaha',
        'lokasi_usaha',
        'lama_usaha',
        'lapangan_kerja',
        'motivasi',
        'created_at',
    ];

    public function kuesioner(): BelongsTo
    {
        return $this->belongsTo(Kuesioner::class, 'id_kuesioner', 'id_kuesioner');
    }
}
