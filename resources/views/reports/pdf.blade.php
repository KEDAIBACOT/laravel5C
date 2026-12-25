<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
    <style>
        @page { margin: 28mm 15mm 18mm; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 9pt; color: #222; }
        header { position: fixed; top: -20mm; left: 0; right: 0; border-bottom: 0.6mm solid #2f5d50; padding-bottom: 2mm; }
        header strong { font-size: 14pt; color: #2f5d50; }
        footer { position: fixed; bottom: -11mm; left: 0; right: 0; font-size: 8pt; color: #666; }
        footer .page:after { content: counter(page); }
        h1 { font-size: 13pt; margin: 0 0 1mm; }
        table { width: 100%; border-collapse: collapse; margin-top: 4mm; }
        th { background: #2f5d50; color: #fff; text-align: left; padding: 2mm; }
        td { border-bottom: 0.2mm solid #ccc; padding: 2mm; vertical-align: top; }
        tr { page-break-inside: avoid; }
        .num { text-align: right; white-space: nowrap; }
        .total td { font-weight: bold; border-top: 0.4mm solid #2f5d50; }
        .sign { margin-top: 10mm; margin-left: 65%; }
        .sign p { height: 18mm; margin: 0; }
        .sign div { border-top: 0.2mm solid #222; }
    </style>
</head>
<body>
    <header><strong>PRELOVED MARKET</strong><br>Marketplace barang bekas multi-penjual</header>
    <footer>Dicetak {{ Format::date(now(), true) }} · Halaman <span class="page"></span></footer>
    <h1>@yield('title')</h1>
    @yield('content')
</body>
</html>
