<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KuesionerKuliah extends Model
{
    protected $table = 'tb_kuesioner_kuliah';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'id_kuesioner',
        'kampus',
        'alamat_kampus',
        'fakultas',
        'prodi',
        'ipk',
        'tanggal_masuk',
        'tanggal_lulus',
        'created_at',
    ];

    public function kuesioner(): BelongsTo
    {
        return $this->belongsTo(Kuesioner::class, 'id_kuesioner', 'id_kuesioner');
    }
}
