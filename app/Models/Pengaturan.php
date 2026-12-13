<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Pengaturan aplikasi berbentuk kunci-nilai. Selalu dibaca dari database
 * (tanpa cache statis) agar aman di Octane.
 */
class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $primaryKey = 'kunci';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['kunci', 'nilai'];

    public static function ambil(string $kunci, ?string $bawaan = null): ?string
    {
        return static::query()->whereKey($kunci)->value('nilai') ?? $bawaan;
    }

    public static function simpan(string $kunci, string $nilai): void
    {
        static::query()->updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
    }

    /**
     * Logo unggahan bila ada, selain itu logo bawaan.
     */
    public static function logoUrl(): string
    {
        $diubah = static::query()->whereKey('logo')->value('updated_at');

        return $diubah ? route('logo', ['v' => $diubah->timestamp]) : asset('assets/img/logo.png');
    }
}
