<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventarisLabelController extends Controller
{
    public function show(Request $request, Inventaris $inventaris): View
    {
        $inventaris->loadMissing('lokasi');

        $inventaris->loadMissing('lokasi');

        // Paling banyak sejumlah barangnya.
        $jumlahCetak = max(min($request->integer('cetak', $inventaris->jumlah), $inventaris->jumlah), 1);

        $labels = collect(range(1, $jumlahCetak))->map(fn () => [
            'nama' => $inventaris->nama,
            'kode' => sprintf(
                '%s/%s/%s',
                $inventaris->kode_invt,
                $inventaris->masuk->format('m/Y'),
                str_replace(' ', '', $inventaris->lokasi->nama),
            ),
        ]);

        return view('pages.inventaris.label', [
            'inventaris' => $inventaris,
            'labels' => $labels,
        ]);
    }
}
