<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jurusan extends Model
{
    protected $table = 'tb_jurusan';

    protected $primaryKey = 'id_jurusan';

    public $timestamps = false;

    protected $fillable = [
        'inisial',
        'nama_jurusan',
    ];

    public function profiles(): HasMany
    {
        return $this->hasMany(Profile::class, 'id_jurusan', 'id_jurusan');
    }
}
