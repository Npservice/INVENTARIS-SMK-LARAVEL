<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Support\InventarisKode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function edit(): View
    {
        return view('pages.pengaturan.index', ['awalanKode' => InventarisKode::awalan()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            // Kolom kode 20 karakter: sisakan 6 untuk nomor urut.
            'awalan_kode' => ['required', 'string', 'max:14', 'regex:#^[A-Za-z0-9/_.\-]*[A-Za-z/_.\-]$#'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:1024'],
        ], [
            'awalan_kode.regex' => 'Awalan hanya boleh huruf, angka, / _ . - dan tidak boleh diakhiri angka.',
        ]);

        Pengaturan::simpan('awalan_kode', $data['awalan_kode']);

        // Disimpan di database agar tidak hilang saat container dibuat ulang.
        if ($logo = $request->file('logo')) {
            Pengaturan::simpan('logo', 'data:'.$logo->getMimeType().';base64,'.base64_encode($logo->get()));
        }

        return redirect()->route('pengaturan')->with('tersimpan', 'Pengaturan disimpan.');
    }

    public function logo(): Response
    {
        $logo = Pengaturan::ambil('logo');

        abort_if($logo === null, 404);

        [$tipe, $isi] = explode(';base64,', substr($logo, 5), 2);

        return response(base64_decode($isi), 200, [
            'Content-Type' => $tipe,
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
