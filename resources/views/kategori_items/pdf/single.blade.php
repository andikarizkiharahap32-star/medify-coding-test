<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Detail Kategori - {{ $kategori->kode }}</title>
    <style>
        @page {
            margin: 30px 30px 60px 30px;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
        }
        h2 {
            margin: 0 0 12px 0;
            padding-bottom: 6px;
            border-bottom: 2px solid #333;
        }
        .info-table {
            width: 100%;
            margin-bottom: 18px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 4px 6px;
        }
        .info-label {
            width: 130px;
            font-weight: bold;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        .items-table th,
        .items-table td {
            border: 1px solid #444;
            padding: 6px 8px;
            text-align: left;
        }
        .items-table th {
            background-color: #f0f0f0;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        footer {
            position: fixed;
            bottom: -35px;
            left: 0;
            right: 0;
            height: 25px;
            border-top: 1px solid #999;
            padding-top: 6px;
            font-size: 10px;
            color: #555;
            text-align: right;
        }
    </style>
</head>
<body>
    <footer>
        Dicetak pada: {{ $printedAt }}
    </footer>

    <h2>Detail Master Kategori Item</h2>

    <table class="info-table">
        <tr>
            <td class="info-label">Nama Kategori</td>
            <td style="width: 10px;">:</td>
            <td>{{ $kategori->nama }}</td>
        </tr>
        <tr>
            <td class="info-label">Kode Kategori</td>
            <td>:</td>
            <td>{{ $kategori->kode }}</td>
        </tr>
    </table>

    <h4>Daftar Item pada Kategori Ini</h4>
    <table class="items-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Kode</th>
                <th>Nama Item</th>
                <th>Jenis</th>
                <th>Supplier</th>
                <th class="text-right">Harga Beli</th>
                <th class="text-right">Laba (%)</th>
                <th class="text-right">Harga Jual</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategori->masterItems as $idx => $item)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->jenis }}</td>
                <td>{{ $item->supplier }}</td>
                <td class="text-right">{{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                <td class="text-right">{{ $item->laba }}%</td>
                <td class="text-right">{{ number_format(round($item->harga_beli + $item->harga_beli * $item->laba / 100), 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Belum ada item yang memiliki kategori ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
