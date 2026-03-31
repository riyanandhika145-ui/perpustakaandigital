<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Peminjaman</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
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
            background-color: #10b981;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            font-size: 10px;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
        .badge-disetujui {
            background-color: #d1fae5;
            color: #065f46;
        }
        .badge-ditolak {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .badge-dipinjam {
            background-color: #dbeafe;
            color: #1e40af;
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
        <h1>LAPORAN DATA PEMINJAMAN & PENGEMBALIAN</h1>
        <p>Perpustakaan Digital Library</p>
        <p>Tanggal Cetak: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="15%">Peminjam</th>
                <th width="20%">Judul Buku</th>
                <th width="7%">Jumlah</th>
                <th width="10%">Tgl Pinjam</th>
                <th width="10%">Tgl Kembali</th>
                <th width="12%">Status Konfirmasi</th>
                <th width="12%">Status Peminjaman</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->user->name }}</td>
                <td>{{ $item->buku->Judul }}</td>
                <td>{{ $item->jumlah }}</td>
                <td>{{ $item->TanggalPeminjaman->format('d/m/Y') }}</td>
                <td>{{ $item->TanggalPengembalian ? $item->TanggalPengembalian->format('d/m/Y') : '-' }}</td>
                <td>
                    <span class="badge badge-{{ $item->status_konfirmasi }}">
                        {{ ucfirst($item->status_konfirmasi) }}
                    </span>
                </td>
                <td>
                    <span class="badge badge-{{ $item->StatusPeminjaman }}">
                        {{ ucfirst(str_replace('_', ' ', $item->StatusPeminjaman)) }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Total Peminjaman: {{ $data->count() }} | Dicetak oleh: {{ Auth::user()->name }}</p>
    </div>
</body>
</html>
