<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KuesionerBekerja extends Model
{
    protected $table = 'tb_kuesioner_bekerja';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'id_kuesioner',
        'id_perusahaan',
        'jabatan',
        'alamat_perusahaan',
        'status_pekerjaan',
        'pendapatan',
        'created_at',
        'tahun_mulai',
        'tahun_selesai',
    ];

    public function kuesioner(): BelongsTo
    {
        return $this->belongsTo(Kuesioner::class, 'id_kuesioner', 'id_kuesioner');
    }

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan', 'id_perusahaan');
    }
}
