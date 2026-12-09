<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kuesioner extends Model
{
    protected $table = 'tb_kuesioner';

    protected $primaryKey = 'id_kuesioner';

    public $timestamps = false;

    protected $fillable = [
        'id_profile',
        'status',
        'tantangan_lulus',
        'status_display',
        'feedback',
        'kesesuaian_jurusan',
        'created_at',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'id_profile', 'id_profile');
    }

    public function bekerja(): HasOne
    {
        return $this->hasOne(KuesionerBekerja::class, 'id_kuesioner', 'id_kuesioner');
    }

    public function kuliah(): HasOne
    {
        return $this->hasOne(KuesionerKuliah::class, 'id_kuesioner', 'id_kuesioner');
    }

    public function wirausaha(): HasOne
    {
        return $this->hasOne(KuesionerWirausaha::class, 'id_kuesioner', 'id_kuesioner');
    }

    public function magang(): HasOne
    {
        return $this->hasOne(KuesionerMagang::class, 'id_kuesioner', 'id_kuesioner');
    }

    public function belum(): HasOne
    {
        return $this->hasOne(KuesionerBelum::class, 'id_kuesioner', 'id_kuesioner');
    }
}
