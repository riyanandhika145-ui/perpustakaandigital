@extends('layouts.sidebar', ['sidebarColor' => '#4f46e5'])

@section('title', 'Kelola Petugas')
@section('page-title', 'Kelola Petugas')

@section('sidebar-menu')
<div class="menu-section">
    <div class="menu-label">Main</div>
    <a href="{{ route('admin.dashboard') }}" class="menu-item">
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
    <a href="{{ route('ulasan.index') }}" class="menu-item">
        <span class="menu-icon">⭐</span>
        <span>Kelola Ulasan</span>
    </a>
    <a href="{{ route('admin.petugas.index') }}" class="menu-item active">
        <span class="menu-icon">👨‍💼</span>
        <span>Kelola Petugas</span>
    </a>
</div>

<div class="menu-section">
    <div class="menu-label">User Management</div>
    <a href="{{ route('admin.users.index') }}" class="menu-item">
        <span class="menu-icon">👥</span>
        <span>Kelola User</span>
    </a>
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
        <h2 style="font-size: 1.5rem; font-weight: 700; color: #1a202c;">Daftar Petugas</h2>
        <a href="{{ route('admin.petugas.create') }}" style="background: #10b981; color: white; padding: 0.625rem 1.25rem; border-radius: 8px; text-decoration: none; font-weight: 500; font-size: 0.875rem;">+ Tambah Petugas</a>
    </div>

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

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">No</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Nama</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Email</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Terdaftar</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($petugas as $index => $item)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $petugas->firstItem() + $index }}</td>
                        <td style="padding: 0.75rem; color: #2d3748; font-weight: 500;">{{ $item->name }}</td>
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $item->email }}</td>
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $item->created_at->format('d/m/Y') }}</td>
                        <td style="padding: 0.75rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.petugas.edit', $item->id) }}" style="background: #f59e0b; color: white; padding: 0.375rem 0.75rem; border-radius: 6px; text-decoration: none; font-size: 0.875rem; font-weight: 500;">Edit</a>
                                
                                <form action="{{ route('admin.petugas.destroy', $item->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin hapus petugas ini?')" style="background: #ef4444; color: white; padding: 0.375rem 0.75rem; border-radius: 6px; border: none; cursor: pointer; font-size: 0.875rem; font-weight: 500;">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 2rem; text-align: center; color: #718096;">Tidak ada data petugas</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 1.5rem;">
        {{ $petugas->links() }}
    </div>
</div>
@endsection
