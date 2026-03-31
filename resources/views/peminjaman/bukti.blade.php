<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Peminjaman Buku</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            padding: 20px;
            background: #f5f5f5;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #4f46e5;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #4f46e5;
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #666;
            font-size: 14px;
        }
        
        .bukti-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .info-row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #4a5568;
            width: 200px;
        }
        
        .info-value {
            color: #2d3748;
            flex: 1;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        
        .status-disetujui {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-ditolak {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #e2e8f0;
            text-align: center;
            color: #718096;
            font-size: 12px;
        }
        
        .actions {
            margin-top: 30px;
            text-align: center;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            margin: 0 10px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .btn-print {
            background: #4f46e5;
            color: white;
        }
        
        .btn-print:hover {
            background: #4338ca;
        }
        
        .btn-back {
            background: #6b7280;
            color: white;
        }
        
        .btn-back:hover {
            background: #4b5563;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .container {
                box-shadow: none;
                padding: 20px;
            }
            
            .actions {
                display: none;
            }
        }
        
        .note {
            background: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 15px;
            margin-top: 20px;
            border-radius: 4px;
        }
        
        .note p {
            color: #1e40af;
            font-size: 13px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 BUKTI PEMINJAMAN BUKU</h1>
            <p>E-Book House - Perpustakaan Digital</p>
        </div>
        
        <div class="bukti-info">
            <div class="info-row">
                <div class="info-label">No. Peminjaman</div>
                <div class="info-value">#{{ str_pad($peminjaman->PeminjamanID, 6, '0', STR_PAD_LEFT) }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Nama Peminjam</div>
                <div class="info-value">{{ $peminjaman->user->name }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Email</div>
                <div class="info-value">{{ $peminjaman->user->email }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Judul Buku</div>
                <div class="info-value"><strong>{{ $peminjaman->buku->Judul }}</strong></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Penulis</div>
                <div class="info-value">{{ $peminjaman->buku->Penulis }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Penerbit</div>
                <div class="info-value">{{ $peminjaman->buku->Penerbit }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Jumlah Buku</div>
                <div class="info-value">{{ $peminjaman->jumlah }} buku</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Tanggal Peminjaman</div>
                <div class="info-value">{{ $peminjaman->TanggalPeminjaman->format('d F Y') }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Status Konfirmasi</div>
                <div class="info-value">
                    @if($peminjaman->status_konfirmasi == 'pending')
                        <span class="status-badge status-pending">⏳ Menunggu Konfirmasi</span>
                    @elseif($peminjaman->status_konfirmasi == 'disetujui')
                        <span class="status-badge status-disetujui">✓ Disetujui</span>
                    @else
                        <span class="status-badge status-ditolak">✗ Ditolak</span>
                    @endif
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Tanggal Cetak</div>
                <div class="info-value">{{ now()->format('d F Y, H:i') }} WIB</div>
            </div>
        </div>
        
        <div class="note">
            <p><strong>Catatan Penting:</strong></p>
            <p>• Bukti peminjaman ini adalah bukti sah pengajuan peminjaman buku.</p>
            <p>• Peminjaman akan diproses setelah mendapat konfirmasi dari admin/petugas.</p>
            <p>• Simpan bukti ini sebagai referensi peminjaman Anda.</p>
            <p>• Untuk informasi lebih lanjut, hubungi admin perpustakaan.</p>
        </div>
        
        <div class="footer">
            <p>Dokumen ini dicetak secara otomatis oleh sistem E-Book House</p>
            <p>© 2026 E-Book House. All rights reserved.</p>
        </div>
        
        <div class="actions">
            <button onclick="window.print()" class="btn btn-print">🖨️ Cetak Bukti</button>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-back">← Kembali</a>
        </div>
    </div>
</body>
</html>
