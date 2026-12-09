<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TempatMagang extends Model
{
    protected $table = 'tb_tempat_magang';

    protected $primaryKey = 'id_tempat_magang';

    public $timestamps = false;

    protected $fillable = [
        'nama_tempat',
        'lokasi',
        'created_at',
    ];

    public function magangDetails(): HasMany
    {
        return $this->hasMany(KuesionerMagang::class, 'id_tempat_magang', 'id_tempat_magang');
    }
}
