<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Label - {{ $inventaris->nama }}</title>
    <link rel="icon" href="{{ \App\Models\Pengaturan::logoUrl() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <style>
        @page { size: A4 portrait; margin: 8mm; }

        .label-sheet {
            display: grid;
            grid-template-columns: repeat(3, 62mm);
            grid-auto-rows: 26mm;
            gap: 2mm;
            width: 190mm;
            margin: 0 auto 8mm;
        }
        .label-card {
            display: flex;
            flex-direction: column;
            width: 62mm;
            height: 26mm;
            overflow: hidden;
            border: .3mm solid #3e4095;
            border-radius: 1.8mm;
            background: #fff;
            color: #0f172a;
            font-family: Arial, Helvetica, sans-serif;
            box-sizing: border-box;
            break-inside: avoid;
        }
        .label-header {
            display: flex;
            align-items: center;
            gap: 1.8mm;
            height: 8.6mm;
            flex: none;
            padding: 0 1.8mm;
            border-bottom: .7mm solid #fef114;
            background: #3e4095;
            color: #fff;
            line-height: 1.2;
            white-space: nowrap;
        }
        .label-header img { flex: none; width: 9.2mm; padding: .35mm .5mm; border-radius: 1mm; background: #fff; }
        .label-header div { flex: 1; margin-right: 11mm; text-align: center; }
        .label-header strong { display: block; font-size: 7.6pt; letter-spacing: .12em; text-transform: uppercase; }
        .label-header span { display: block; font-size: 5.4pt; letter-spacing: .03em; opacity: .9; }
        .label-body {
            display: flex;
            flex: 1;
            flex-direction: column;
            align-items: center;
            justify-content: space-evenly;
            min-height: 0;
            padding: .4mm 2mm;
            text-align: center;
        }
        .label-name {
            margin: 0;
            overflow-wrap: anywhere;
            font-size: 8.4pt;
            font-weight: 700;
            line-height: 1.12;
        }
        .label-code {
            width: 100%;
            margin: 0;
            padding: .7mm 1mm;
            border-radius: 1mm;
            background: #eef0fb;
            color: #3e4095;
            font-family: Consolas, "Courier New", monospace;
            font-size: 7.2pt;
            font-weight: 700;
            line-height: 1.1;
            overflow-wrap: anywhere;
            box-sizing: border-box;
        }
        @media screen {
            .label-sheet { padding: 6mm; box-sizing: content-box; border: 1px solid #e2e8f0; box-shadow: 0 12px 32px rgba(15, 23, 42, .08); background: #fff; }
            .sheet-scroll { overflow-x: auto; }
        }
        @media print {
            html, body { width: auto; min-height: 0; margin: 0; padding: 0; background: #fff !important; }
            .no-print { display: none !important; }
            .sheet-scroll { overflow: visible; }
            .label-sheet { margin: 0 auto; break-after: page; page-break-after: always; }
            .label-sheet:last-child { break-after: auto; page-break-after: auto; }
            .label-card { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-100 p-6 font-sans text-slate-700 antialiased">
    <div class="no-print mb-6 flex items-center justify-center gap-4">
        <span class="text-sm font-semibold text-slate-600">{{ $labels->count() }} label · {{ $labels->chunk(30)->count() }} lembar A4</span>
        <button type="button" onclick="window.print()" style="padding:.3rem .7rem;border-radius:.5rem;font-size:.78rem" class="bg-indigo-600 font-semibold text-white shadow-sm hover:bg-indigo-700">Cetak label</button>
    </div>
    <main class="sheet-scroll">
        @foreach ($labels->chunk(30) as $sheet)
            <div class="label-sheet" aria-label="Lembar label {{ $loop->iteration }}">
                @foreach ($sheet as $label)
                    <article class="label-card">
                        <div class="label-header">
                            <img src="{{ \App\Models\Pengaturan::logoUrl() }}" alt="">
                            <div><strong>Inventaris</strong><span>SMK ANNUR BULULAWANG</span></div>
                        </div>
                        <div class="label-body">
                            <p class="label-name">{{ $label['nama'] }}</p>
                            <p class="label-code">{{ $label['kode'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @endforeach
    </main>
    <script>
        window.addEventListener('load', function () {
            // Nama panjang dikecilkan sampai muat dua baris (paling kecil 5pt, setelah itu boleh lebih dari dua baris).
            document.querySelectorAll('.label-name').forEach(function (name) {
                for (let size = 8.4; name.offsetHeight > 27 && size > 5; size -= 0.2) {
                    name.style.fontSize = (size - 0.2) + 'pt';
                }
            });

            window.print();
        });
    </script>
</body>
</html>
