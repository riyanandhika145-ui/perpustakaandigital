@extends('layouts.sidebar', ['sidebarColor' => Auth::user()->isAdmin() ? '#4f46e5' : '#059669'])

@section('title', 'Data Kategori')
@section('page-title', 'Data Kategori Buku')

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
    <a href="{{ route('kategori.index') }}" class="menu-item active">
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
@endsection

@section('content')
<div style="background: white; border-radius: 12px; padding: 2rem; border: 1px solid #e2e8f0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.5rem; font-weight: 700; color: #1a202c;">Daftar Kategori</h2>
        <a href="{{ route('kategori.create') }}" style="background: #10b981; color: white; padding: 0.625rem 1.25rem; border-radius: 8px; text-decoration: none; font-weight: 500; font-size: 0.875rem;">+ Tambah Kategori</a>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">No</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Nama Kategori</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Jumlah Buku</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $index => $kategori)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $kategoris->firstItem() + $index }}</td>
                        <td style="padding: 0.75rem; color: #2d3748; font-weight: 500;">{{ $kategori->NamaKategori }}</td>
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $kategori->buku_count }} buku</td>
                        <td style="padding: 0.75rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('kategori.edit', $kategori->KategoriID) }}" style="background: #f59e0b; color: white; padding: 0.375rem 0.75rem; border-radius: 6px; text-decoration: none; font-size: 0.875rem; font-weight: 500;">Edit</a>
                                <form action="{{ route('kategori.destroy', $kategori->KategoriID) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin hapus kategori ini?')" style="background: #ef4444; color: white; padding: 0.375rem 0.75rem; border-radius: 6px; border: none; cursor: pointer; font-size: 0.875rem; font-weight: 500;">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding: 2rem; text-align: center; color: #718096;">Tidak ada data kategori</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 1.5rem;">
        {{ $kategoris->links() }}
    </div>
</div>
@endsection
