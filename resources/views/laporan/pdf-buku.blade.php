<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #4f46e5;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DATA BUKU</h1>
        <p>Perpustakaan Digital Library</p>
        <p>Tanggal Cetak: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Judul</th>
                <th width="20%">Penulis</th>
                <th width="15%">Penerbit</th>
                <th width="10%">Tahun</th>
                <th width="10%">Stok</th>
                <th width="15%">Kategori</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $buku)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $buku->Judul }}</td>
                <td>{{ $buku->Penulis }}</td>
                <td>{{ $buku->Penerbit }}</td>
                <td>{{ $buku->TahunTerbit }}</td>
                <td>{{ $buku->stok }}</td>
                <td>{{ $buku->kategoris->pluck('NamaKategori')->join(', ') ?: '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Total Buku: {{ $data->count() }} | Dicetak oleh: {{ Auth::user()->name }}</p>
    </div>
</body>
</html>
