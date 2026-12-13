<?php

namespace App\Http\Controllers;

use App\Models\KritikSaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KritikSaranFormController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('kritikSaran', [
            'nama' => ['required', 'string', 'max:100'],
            'kritik_saran' => ['required', 'string', 'max:2000'],
        ]);

        KritikSaran::create($data);

        return redirect()->route('login')->with('kritik_saran_terkirim', 'Terima kasih, masukan Anda sudah terkirim.');
    }
}
