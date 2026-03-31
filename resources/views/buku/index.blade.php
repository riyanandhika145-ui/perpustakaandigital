@extends('layouts.sidebar', ['sidebarColor' => Auth::user()->isAdmin() ? '#4f46e5' : (Auth::user()->isPetugas() ? '#059669' : '#7c3aed')])

@section('title', 'Data Buku')
@section('page-title', 'Data Buku')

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
    <a href="{{ route('buku.index') }}" class="menu-item {{ Request::is('buku*') ? 'active' : '' }}">
        <span class="menu-icon">📚</span>
        <span>Kelola Buku</span>
    </a>
    <a href="{{ route('kategori.index') }}" class="menu-item {{ Request::is('kategori*') ? 'active' : '' }}">
        <span class="menu-icon">📑</span>
        <span>Kelola Kategori</span>
    </a>
    <a href="{{ route('ulasan.index') }}" class="menu-item {{ Request::is('ulasan*') ? 'active' : '' }}">
        <span class="menu-icon">⭐</span>
        <span>Kelola Ulasan</span>
    </a>
    @if(Auth::user()->isAdmin())
    <a href="{{ route('admin.petugas.index') }}" class="menu-item {{ Request::is('admin/petugas*') ? 'active' : '' }}">
        <span class="menu-icon">👨‍💼</span>
        <span>Kelola Petugas</span>
    </a>
    @endif
    @if(Auth::user()->isPetugas())
    <a href="{{ route('petugas.petugas.index') }}" class="menu-item {{ Request::is('petugas/kelola-petugas*') ? 'active' : '' }}">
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
    <a href="{{ route('laporan.index') }}" class="menu-item">
        <span class="menu-icon">📊</span>
        <span>Laporan</span>
    </a>
</div>
@else
<div class="menu-section">
    <div class="menu-label">Library</div>
    <a href="{{ route('buku.index') }}" class="menu-item active">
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
    <a href="{{ route('peminjaman.index') }}" class="menu-item">
        <span class="menu-icon">📋</span>
        <span>Riwayat Pinjam</span>
    </a>
</div>
@endif
@endsection

@section('content')
<div style="background: white; border-radius: 12px; padding: 2rem; border: 1px solid #e2e8f0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.5rem; font-weight: 700; color: #1a202c;">Daftar Buku</h2>
        @if(Auth::user()->isAdmin() || Auth::user()->isPetugas())
            <a href="{{ route('buku.create') }}" style="background: #10b981; color: white; padding: 0.625rem 1.25rem; border-radius: 8px; text-decoration: none; font-weight: 500; font-size: 0.875rem;">+ Tambah Buku</a>
        @endif
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">No</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Cover</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Judul</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Penulis</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Penerbit</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Tahun</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Stok</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Kategori</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bukus as $index => $buku)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $bukus->firstItem() + $index }}</td>
                        <td style="padding: 0.75rem;">
                            @if($buku->cover)
                                <img src="{{ asset('images/covers/' . $buku->cover) }}" alt="{{ $buku->Judul }}" style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px; border: 1px solid #e2e8f0;">
                            @else
                                <div style="width: 50px; height: 70px; background: #f3f4f6; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">📚</div>
                            @endif
                        </td>
                        <td style="padding: 0.75rem; color: #2d3748; font-weight: 500;">{{ $buku->Judul }}</td>
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $buku->Penulis }}</td>
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $buku->Penerbit }}</td>
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $buku->TahunTerbit }}</td>
                        <td style="padding: 0.75rem;">
                            @if($buku->stok > 0)
                                <span style="background: #d1fae5; color: #065f46; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.875rem; font-weight: 600;">
                                    {{ $buku->stok }} buku
                                </span>
                            @else
                                <span style="background: #fee2e2; color: #991b1b; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.875rem; font-weight: 600;">
                                    Habis
                                </span>
                            @endif
                        </td>
                        <td style="padding: 0.75rem;">
                            @foreach($buku->kategoris as $kategori)
                                <span style="background: #dbeafe; color: #1e40af; padding: 0.25rem 0.625rem; border-radius: 12px; font-size: 0.75rem; font-weight: 500; display: inline-block; margin: 0.125rem;">
                                    {{ $kategori->NamaKategori }}
                                </span>
                            @endforeach
                        </td>
                        <td style="padding: 0.75rem;">
                            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                <a href="{{ route('buku.show', $buku->BukuID) }}" style="background: #3b82f6; color: white; padding: 0.375rem 0.75rem; border-radius: 6px; text-decoration: none; font-size: 0.875rem; font-weight: 500;">Detail</a>
                                @if(Auth::user()->isAdmin() || Auth::user()->isPetugas())
                                    <a href="{{ route('buku.edit', $buku->BukuID) }}" style="background: #f59e0b; color: white; padding: 0.375rem 0.75rem; border-radius: 6px; text-decoration: none; font-size: 0.875rem; font-weight: 500;">Edit</a>
                                    <form action="{{ route('buku.destroy', $buku->BukuID) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin hapus buku ini?')" style="background: #ef4444; color: white; padding: 0.375rem 0.75rem; border-radius: 6px; border: none; cursor: pointer; font-size: 0.875rem; font-weight: 500;">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="padding: 2rem; text-align: center; color: #718096;">Tidak ada data buku</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 1.5rem;">
        {{ $bukus->links() }}
    </div>
</div>
@endsection
