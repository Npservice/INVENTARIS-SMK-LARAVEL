<?php

namespace App\Support;

use App\Models\Inventaris;
use App\Models\Pengaturan;

class InventarisKode
{
    public const AWALAN_BAWAAN = 'INV/SMKUN/';

    public static function awalan(): string
    {
        return Pengaturan::ambil('awalan_kode', self::AWALAN_BAWAAN);
    }

    /**
     * Nomor urut melanjutkan angka terbesar dari semua kode, termasuk yang berawalan lama.
     */
    public static function next(): string
    {
        $terbesar = Inventaris::query()->pluck('kode_invt')
            ->map(fn (string $kode): int => preg_match('/\d+$/', $kode, $angka) ? (int) $angka[0] : 0)
            ->max();

        return self::awalan().str_pad((string) ($terbesar + 1), 4, '0', STR_PAD_LEFT);
    }
}
