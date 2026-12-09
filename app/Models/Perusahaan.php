<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perusahaan extends Model
{
    protected $table = 'tb_perusahaan';

    protected $primaryKey = 'id_perusahaan';

    public $timestamps = true;

    protected $fillable = [
        'nama_perusahaan',
        'alamat_perusahaan',
        'kategori_perusahaan',
    ];

    public function bekerjaDetails(): HasMany
    {
        return $this->hasMany(KuesionerBekerja::class, 'id_perusahaan', 'id_perusahaan');
    }
}
