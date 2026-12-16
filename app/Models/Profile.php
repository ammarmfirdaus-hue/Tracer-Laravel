<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\Rule;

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

    public static function normalizeNisn(?string $nisn): string
    {
        return preg_replace('/\s+/', '', trim((string) $nisn)) ?? '';
    }

    public static function nisnRules(?int $ignoreProfileId = null): array
    {
        return [
            'required',
            'digits:10',
            Rule::unique('tb_profile', 'nisn')->ignore($ignoreProfileId, 'id_profile'),
        ];
    }

    public static function nisnMessages(): array
    {
        return [
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.digits' => 'NISN harus terdiri dari 10 digit angka.',
            'nisn.unique' => 'NISN sudah terdaftar pada akun lain. Silakan login dengan akun yang ada atau hubungi admin.',
        ];
    }

    public static function findActiveOwnerByNisn(string $nisn, ?int $ignoreProfileId = null): ?self
    {
        $normalized = self::normalizeNisn($nisn);
        if ($normalized === '' || $normalized === '-') {
            return null;
        }

        return self::query()
            ->with('login')
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->where('tb_login.role', 'alumni')
            ->where('tb_login.status', true)
            ->where('tb_profile.nisn', $normalized)
            ->when($ignoreProfileId !== null, fn ($q) => $q->where('tb_profile.id_profile', '!=', $ignoreProfileId))
            ->select('tb_profile.*')
            ->first();
    }
}
