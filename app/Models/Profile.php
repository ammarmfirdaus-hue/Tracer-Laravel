<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profile extends Model
{
    protected $table = 'tb_profile';

    protected $primaryKey = 'id_profile';

    public $timestamps = false;

    protected $fillable = [
        'id_login',
        'gender',
        'id_jurusan',
        'id_angkatan',
        'nisn',
        'no_hp',
    ];

    public function login(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_login', 'id_login');
    }

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class, 'id_jurusan', 'id_jurusan');
    }

    public function angkatan(): BelongsTo
    {
        return $this->belongsTo(Angkatan::class, 'id_angkatan', 'id_angkatan');
    }

    public function kuesioners(): HasMany
    {
        return $this->hasMany(Kuesioner::class, 'id_profile', 'id_profile');
    }
}
