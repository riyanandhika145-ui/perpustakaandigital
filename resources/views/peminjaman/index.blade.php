@extends('layouts.sidebar', ['sidebarColor' => Auth::user()->isAdmin() ? '#4f46e5' : (Auth::user()->isPetugas() ? '#059669' : '#7c3aed')])

@section('title', 'Data Peminjaman')
@section('page-title', 'Data Peminjaman Buku')

@section('sidebar-menu')
<div class="menu-section">
    <div class="menu-label">Main</div>
    <a href="{{ 
        Auth::user()->isAdmin() ? route('admin.dashboard') :
        (Auth::user()->isPetugas() ? route('petugas.dashboard') :
        route('user.dashboard')) 
    }}" class="menu-item">
        <span class="menu-icon">🏠</span>
        <span>Dashboard</span>
    </a>
</div>

@if(Auth::user()->isAdmin() || Auth::user()->isPetugas())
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
    <a href="{{ route('ulasan.index') }}" class="menu-item">
        <span class="menu-icon">⭐</span>
        <span>Kelola Ulasan</span>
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
    <a href="{{ route('peminjaman.index') }}" class="menu-item active">
        <span class="menu-icon">📋</span>
        <span>Peminjaman</span>
    </a>
</div>

<div class="menu-section">
    <div class="menu-label">Reports</div>
    <a href="{{ route('laporan.index') }}" class="menu-item">
        <span class="menu-icon">📊</span>
        <span>Laporan</span>
    </a>
</div>
@else
<div class="menu-section">
    <div class="menu-label">Library</div>
    <a href="{{ route('buku.index') }}" class="menu-item">
        <span class="menu-icon">📚</span>
        <span>Lihat Buku</span>
    </a>
    <a href="{{ route('kategori.index') }}" class="menu-item">
        <span class="menu-icon">📑</span>
        <span>Lihat Kategori</span>
    </a>
</div>

<div class="menu-section">
    <div class="menu-label">My Activity</div>
    <a href="{{ route('peminjaman.create') }}" class="menu-item">
        <span class="menu-icon">➕</span>
        <span>Pinjam Buku</span>
    </a>
    <a href="{{ route('peminjaman.index') }}" class="menu-item active">
        <span class="menu-icon">📋</span>
        <span>Riwayat Pinjam</span>
    </a>
</div>
@endif
@endsection

@section('content')
<div style="background: white; border-radius: 12px; padding: 2rem; border: 1px solid #e2e8f0;">
    @if(session('success'))
        <div style="background: #d1fae5; border: 1px solid #a7f3d0; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            <ul style="margin: 0; padding-left: 1.5rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.5rem; font-weight: 700; color: #1a202c;">Daftar Peminjaman</h2>
        @if(Auth::user()->isUser())
            <a href="{{ route('peminjaman.create') }}" style="background: #10b981; color: white; padding: 0.625rem 1.25rem; border-radius: 8px; text-decoration: none; font-weight: 500; font-size: 0.875rem;">+ Pinjam Buku</a>
        @endif
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">No</th>
                    @if(Auth::user()->isAdmin() || Auth::user()->isPetugas())
                        <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Peminjam</th>
                    @endif
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Judul Buku</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Jumlah</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Tgl Pinjam</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Tgl Kembali</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Status Konfirmasi</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Status Peminjaman</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $index => $item)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $peminjaman->firstItem() + $index }}</td>
                        @if(Auth::user()->isAdmin() || Auth::user()->isPetugas())
                            <td style="padding: 0.75rem; color: #2d3748; font-weight: 500;">{{ $item->user->name }}</td>
                        @endif
                        <td style="padding: 0.75rem; color: #2d3748; font-weight: 500;">{{ $item->buku->Judul }}</td>
                        <td style="padding: 0.75rem;">
                            <span style="background: #dbeafe; color: #1e40af; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.875rem; font-weight: 600;">
                                {{ $item->jumlah }} buku
                            </span>
                        </td>
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $item->TanggalPeminjaman->format('d/m/Y') }}</td>
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $item->TanggalPengembalian ? $item->TanggalPengembalian->format('d/m/Y') : '-' }}</td>
                        <td style="padding: 0.75rem;">
                            @if($item->status_konfirmasi == 'pending')
                                <span style="background: #fef3c7; color: #92400e; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">Menunggu</span>
                            @elseif($item->status_konfirmasi == 'disetujui')
                                <span style="background: #d1fae5; color: #065f46; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">Disetujui</span>
                            @elseif($item->status_konfirmasi == 'ditolak')
                                <span style="background: #fee2e2; color: #991b1b; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">Ditolak</span>
                            @endif
                        </td>
                        <td style="padding: 0.75rem;">
                            @if($item->StatusPeminjaman == 'pending')
                                <span style="background: #e0e7ff; color: #3730a3; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">Pending</span>
                            @elseif($item->StatusPeminjaman == 'dipinjam')
                                <span style="background: #fef3c7; color: #92400e; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">Dipinjam</span>
                            @elseif($item->StatusPeminjaman == 'menunggu_pengembalian')
                                <span style="background: #dbeafe; color: #1e40af; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">Menunggu Pengembalian</span>
                            @elseif($item->StatusPeminjaman == 'dikembalikan')
                                <span style="background: #d1fae5; color: #065f46; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">Dikembalikan</span>
                            @elseif($item->StatusPeminjaman == 'ditolak')
                                <span style="background: #fee2e2; color: #991b1b; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">Ditolak</span>
                            @endif
                        </td>
                        <td style="padding: 0.75rem;">
                            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                {{-- Admin/Petugas: Konfirmasi & Tolak untuk status pending --}}
                                @if($item->status_konfirmasi == 'pending' && (Auth::user()->isAdmin() || Auth::user()->isPetugas()))
                                    <form action="{{ route('peminjaman.konfirmasi', $item->PeminjamanID) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" style="background: #10b981; color: white; padding: 0.375rem 0.75rem; border-radius: 6px; border: none; cursor: pointer; font-size: 0.875rem; font-weight: 500;">Konfirmasi</button>
                                    </form>
                                    <form action="{{ route('peminjaman.tolak', $item->PeminjamanID) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Yakin tolak peminjaman ini?')" style="background: #f59e0b; color: white; padding: 0.375rem 0.75rem; border-radius: 6px; border: none; cursor: pointer; font-size: 0.875rem; font-weight: 500;">Tolak</button>
                                    </form>
                                @endif

                                {{-- User: Ajukan Pengembalian saat status dipinjam --}}
                                @if($item->StatusPeminjaman == 'dipinjam' && Auth::user()->isUser() && $item->UserID == Auth::id())
                                    <form action="{{ route('peminjaman.ajukan-pengembalian', $item->PeminjamanID) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" style="background: #3b82f6; color: white; padding: 0.375rem 0.75rem; border-radius: 6px; border: none; cursor: pointer; font-size: 0.875rem; font-weight: 500;">Ajukan Pengembalian</button>
                                    </form>
                                @endif

                                {{-- Admin/Petugas: Kembalikan saat status menunggu_pengembalian --}}
                                @if($item->StatusPeminjaman == 'menunggu_pengembalian' && (Auth::user()->isAdmin() || Auth::user()->isPetugas()))
                                    <form action="{{ route('peminjaman.kembalikan', $item->PeminjamanID) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" style="background: #8b5cf6; color: white; padding: 0.375rem 0.75rem; border-radius: 6px; border: none; cursor: pointer; font-size: 0.875rem; font-weight: 500;">Kembalikan</button>
                                    </form>
                                @endif

                                {{-- User: Tulis Ulasan saat status dikembalikan --}}
                                @if($item->StatusPeminjaman == 'dikembalikan' && Auth::user()->isUser() && $item->UserID == Auth::id())
                                    <a href="{{ route('ulasan.create', ['buku_id' => $item->BukuID]) }}" style="background: #ec4899; color: white; padding: 0.375rem 0.75rem; border-radius: 6px; text-decoration: none; font-size: 0.875rem; font-weight: 500; display: inline-block;">Tulis Ulasan</a>
                                @endif

                                {{-- Cetak Bukti --}}
                                <a href="{{ route('peminjaman.bukti', $item->PeminjamanID) }}" target="_blank" style="background: #6366f1; color: white; padding: 0.375rem 0.75rem; border-radius: 6px; text-decoration: none; font-size: 0.875rem; font-weight: 500; display: inline-block;">Cetak Bukti</a>

                                {{-- Admin/Petugas: Hapus --}}
                                @if(Auth::user()->isAdmin() || Auth::user()->isPetugas())
                                    <form action="{{ route('peminjaman.destroy', $item->PeminjamanID) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin hapus data ini?')" style="background: #ef4444; color: white; padding: 0.375rem 0.75rem; border-radius: 6px; border: none; cursor: pointer; font-size: 0.875rem; font-weight: 500;">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ Auth::user()->isAdmin() || Auth::user()->isPetugas() ? '9' : '8' }}" style="padding: 2rem; text-align: center; color: #718096;">Tidak ada data peminjaman</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 1.5rem;">
        {{ $peminjaman->links() }}
    </div>
</div>
@endsection
