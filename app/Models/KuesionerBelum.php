<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KuesionerBelum extends Model
{
    protected $table = 'tb_kuesioner_belum';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'id_kuesioner',
        'aktivitas_saat_ini',
        'rencana_ke_depan',
        'created_at',
    ];

    public function kuesioner(): BelongsTo
    {
        return $this->belongsTo(Kuesioner::class, 'id_kuesioner', 'id_kuesioner');
    }
}
