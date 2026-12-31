<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Detail Kategori - {{ $kategori->nama }}</title>
    <style>
        @page {
            margin: 30px 30px 60px 30px;
        }
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        footer {
            position: fixed;
            bottom: -35px;
            left: 0;
            right: 0;
            text-align: right;
            font-size: 10px;
            color: #555;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <h2>Detail Kategori Item</h2>
    <p><strong>Kode Kategori:</strong> {{ $kategori->kode }}</p>
    <p><strong>Nama Kategori:</strong> {{ $kategori->nama }}</p>

    <h4>Daftar Master Items</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Item</th>
                <th>Jenis</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Supplier</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategori->masterItems as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->kode }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->jenis }}</td>
                    <td>{{ $item->harga_beli }}</td>
                    <td>{{ round($item->harga_beli + ($item->harga_beli * $item->laba / 100)) }}</td>
                    <td>{{ $item->supplier }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada item pada kategori ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <footer>
        Dicetak pada: {{ $dateTime }}
    </footer>
</body>
</html>