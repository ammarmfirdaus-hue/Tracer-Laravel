<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Angkatan extends Model
{
    protected $table = 'tb_angkatan';

    protected $primaryKey = 'id_angkatan';

    public $timestamps = false;

    protected $fillable = [
        'nomor_angkatan',
        'tahun_masuk',
        'tahun_lulus',
    ];

    public function profiles(): HasMany
    {
        return $this->hasMany(Profile::class, 'id_angkatan', 'id_angkatan');
    }
}
