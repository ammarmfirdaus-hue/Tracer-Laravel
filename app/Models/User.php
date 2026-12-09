<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model autentikasi yang dipetakan langsung ke tabel `tb_login` eksisting.
 */
class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'tb_login';

    protected $primaryKey = 'id_login';

    public $timestamps = false;

    protected $fillable = [
        'email',
        'password',
        'nama',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'status' => 'boolean',
        ];
    }

    /**
     * Tabel `tb_login` tidak memiliki kolom `remember_token`.
     */
    public function getRememberTokenName(): ?string
    {
        return null;
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class, 'id_login', 'id_login');
    }
}
