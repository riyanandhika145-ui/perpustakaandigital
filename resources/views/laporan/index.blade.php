@extends('layouts.sidebar', ['sidebarColor' => Auth::user()->isAdmin() ? '#4f46e5' : '#059669'])

@section('title', 'Laporan Perpustakaan')
@section('page-title', 'Laporan Perpustakaan')

@section('sidebar-menu')
<div class="menu-section">
    <div class="menu-label">Main</div>
    <a href="{{ 
        Auth::user()->isAdmin() ? route('admin.dashboard') :
        route('petugas.dashboard') 
    }}" class="menu-item">
        <span class="menu-icon">🏠</span>
        <span>Dashboard</span>
    </a>
</div>

<div class="menu-section">
    <div class="menu-label">Management</div>
    <a href="{{ route('buku.index') }}" class="menu-item">
        <span class="menu-icon">📚</span>
        <span>Kelola Buku</span>
    </a>
    <a href="{{ route('kategori.index') }}" class="menu-item">
        <span class="menu-icon">📑</span>
        <span>Kelola Kategori</span>
    </a>
    @if(Auth::user()->isAdmin())
    <a href="{{ route('admin.petugas.index') }}" class="menu-item">
        <span class="menu-icon">👨‍💼</span>
        <span>Kelola Petugas</span>
    </a>
    @endif
    @if(Auth::user()->isPetugas())
    <a href="{{ route('petugas.petugas.index') }}" class="menu-item">
        <span class="menu-icon">👨‍💼</span>
        <span>Kelola Petugas</span>
    </a>
    @endif
</div>

<div class="menu-section">
    <div class="menu-label">Transactions</div>
    <a href="{{ route('peminjaman.index') }}" class="menu-item">
        <span class="menu-icon">📋</span>
        <span>Peminjaman</span>
    </a>
</div>

<div class="menu-section">
    <div class="menu-label">Reports</div>
    <a href="{{ route('laporan.index') }}" class="menu-item active">
        <span class="menu-icon">📊</span>
        <span>Laporan</span>
    </a>
</div>
@endsection

@section('content')
<div class="stats-grid" style="margin-bottom: 2rem;">
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Total Buku</div>
                <div class="stat-value">{{ $totalBuku }}</div>
            </div>
            <div class="stat-icon" style="background: #dbeafe; color: #3b82f6;">
                📚
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Total Peminjaman</div>
                <div class="stat-value">{{ $totalPeminjaman }}</div>
            </div>
            <div class="stat-icon" style="background: #d1fae5; color: #10b981;">
                📋
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Peminjaman Aktif</div>
                <div class="stat-value">{{ $peminjamanAktif }}</div>
            </div>
            <div class="stat-icon" style="background: #fef3c7; color: #f59e0b;">
                ⏳
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Total User</div>
                <div class="stat-value">{{ $totalUser }}</div>
            </div>
            <div class="stat-icon" style="background: #fce7f3; color: #ec4899;">
                👥
            </div>
        </div>
    </div>
</div>

<div style="background: white; border-radius: 12px; padding: 2rem; border: 1px solid #e2e8f0; margin-bottom: 1.5rem;">
    <h2 style="font-size: 1.25rem; font-weight: 700; color: #1a202c; margin-bottom: 1rem;">📚 Buku Paling Populer</h2>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">No</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Judul Buku</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Penulis</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Jumlah Peminjaman</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bukuPopuler as $index => $buku)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $index + 1 }}</td>
                        <td style="padding: 0.75rem; color: #2d3748; font-weight: 500;">{{ $buku->Judul }}</td>
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $buku->Penulis }}</td>
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $buku->peminjaman_count }} kali</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding: 2rem; text-align: center; color: #718096;">Belum ada data peminjaman</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="background: white; border-radius: 12px; padding: 2rem; border: 1px solid #e2e8f0; margin-bottom: 1.5rem;">
    <h2 style="font-size: 1.25rem; font-weight: 700; color: #1a202c; margin-bottom: 1rem;">📈 Peminjaman Per Bulan (6 Bulan Terakhir)</h2>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Bulan</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Tahun</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Total Peminjaman</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamanPerBulan as $data)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 0.75rem; color: #2d3748; font-weight: 500;">{{ DateTime::createFromFormat('!m', $data->bulan)->format('F') }}</td>
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $data->tahun }}</td>
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $data->total }} peminjaman</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="padding: 2rem; text-align: center; color: #718096;">Belum ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="background: white; border-radius: 12px; padding: 2rem; border: 1px solid #e2e8f0;">
    <h2 style="font-size: 1.25rem; font-weight: 700; color: #1a202c; margin-bottom: 1rem;">📄 Export Laporan</h2>
    
    @if(session('success'))
        <div style="background: #d1fae5; border: 1px solid #a7f3d0; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            {{ session('error') }}
        </div>
    @endif
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
        <a href="{{ route('laporan.export', ['type' => 'buku']) }}" style="width: 100%; background: #3b82f6; color: white; padding: 1rem; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-size: 0.875rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem; text-decoration: none;">
            <span>📚</span>
            <span>Export Data Buku</span>
        </a>
        
        <a href="{{ route('laporan.export', ['type' => 'peminjaman']) }}" style="width: 100%; background: #10b981; color: white; padding: 1rem; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-size: 0.875rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem; text-decoration: none;">
            <span>📋</span>
            <span>Export Data Peminjaman & pengembalian</span>
        </a>
        
        @if(Auth::user()->isAdmin())
        <a href="{{ route('laporan.export', ['type' => 'user']) }}" style="width: 100%; background: #ec4899; color: white; padding: 1rem; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-size: 0.875rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem; text-decoration: none;">
            <span>👥</span>
            <span>Export Data User</span>
        </a>
        @endif
    </div>
    
    <div style="margin-top: 1rem; padding: 1rem; background: #f8f9fa; border-radius: 8px; color: #6b7280; font-size: 0.875rem;">
        <strong>Catatan:</strong> File akan didownload dalam format PDF yang siap untuk dicetak.
    </div>
</div>
@endsection
