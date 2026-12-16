<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Kuesioner extends Model
{
    public const STATUS_LABELS = [
        'bekerja' => 'Bekerja',
        'kuliah' => 'Kuliah',
        'wirausaha' => 'Wirausaha',
        'magang' => 'Bekerja LN / Magang',
        'belum' => 'Belum Bekerja/Kuliah',
    ];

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

    public static function statusLabel(?string $status): string
    {
        return self::STATUS_LABELS[$status ?? ''] ?? ucfirst((string) $status);
    }

    /**
     * Mengambil 1 baris kuesioner aktif terbaru per (id_profile, status) untuk alumni aktif.
     * Menjaga data historis/duplikat lama tetap aman tanpa mengubah database.
     */
    public static function getEffectiveActiveRows(?int $idAngkatan = null, ?int $idJurusan = null): Collection
    {
        $latestIds = DB::table('tb_kuesioner as k')
            ->join('tb_profile as p', 'p.id_profile', '=', 'k.id_profile')
            ->join('tb_login as l', 'l.id_login', '=', 'p.id_login')
            ->where('l.role', 'alumni')
            ->where('l.status', true)
            ->where('k.status_display', 'Aktif')
            ->when($idAngkatan, fn ($q) => $q->where('p.id_angkatan', $idAngkatan))
            ->when($idJurusan, fn ($q) => $q->where('p.id_jurusan', $idJurusan))
            ->groupBy('k.id_profile', 'k.status')
            ->selectRaw('MAX(k.id_kuesioner) as id_kuesioner');

        $rows = self::query()
            ->joinSub($latestIds, 'latest_k', 'latest_k.id_kuesioner', '=', 'tb_kuesioner.id_kuesioner')
            ->select('tb_kuesioner.id_kuesioner', 'tb_kuesioner.id_profile', 'tb_kuesioner.status', 'tb_kuesioner.kesesuaian_jurusan')
            ->orderByDesc('tb_kuesioner.id_kuesioner')
            ->get();

        return $rows->groupBy('id_profile')->flatMap(function (Collection $group) {
            $nonBelum = $group->where('status', '!=', 'belum');
            if ($nonBelum->isEmpty()) {
                return $group->take(1);
            }

            $belumRow = $group->firstWhere('status', 'belum');
            $maxNonBelumId = (int) $nonBelum->max('id_kuesioner');

            if ($belumRow && (int) $belumRow->id_kuesioner > $maxNonBelumId) {
                return collect([$belumRow]);
            }

            return $nonBelum->values();
        })->values();
    }
}
