@extends('layouts.sidebar', ['sidebarColor' => Auth::user()->isAdmin() ? '#4f46e5' : (Auth::user()->isPetugas() ? '#059669' : '#7c3aed')])

@section('title', 'Detail Ulasan')
@section('page-title', 'Detail Ulasan Buku')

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
    <a href="{{ route('peminjaman.index') }}" class="menu-item">
        <span class="menu-icon">📋</span>
        <span>Riwayat Pinjam</span>
    </a>
    <a href="{{ route('ulasan.index') }}" class="menu-item">
        <span class="menu-icon">⭐</span>
        <span>Ulasan Saya</span>
    </a>
</div>
@endif
@endsection

@section('content')
<div style="max-width: 800px;">
    <div style="background: white; border-radius: 12px; padding: 2rem; border: 1px solid #e2e8f0;">
        
        <!-- Header -->
        <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
            <div style="flex: 1;">
                <h2 style="font-size: 1.5rem; font-weight: 700; color: #1a202c; margin-bottom: 0.5rem;">{{ $ulasan->buku->Judul }}</h2>
                <p style="color: #6b7280; margin-bottom: 1rem;">oleh {{ $ulasan->buku->Penulis }}</p>
                
                <!-- Rating -->
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                    <div style="display: flex; gap: 0.25rem;">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $ulasan->Rating)
                                <span style="color: #fbbf24; font-size: 1.5rem;">⭐</span>
                            @else
                                <span style="color: #d1d5db; font-size: 1.5rem;">⭐</span>
                            @endif
                        @endfor
                    </div>
                    <span style="color: #6b7280; font-weight: 600;">{{ $ulasan->Rating }}/5</span>
                </div>
                
                <!-- Reviewer Info -->
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <div style="width: 40px; height: 40px; background: #e2e8f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; color: #4a5568;">
                            {{ strtoupper(substr($ulasan->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight: 600; color: #2d3748;">{{ $ulasan->user->name }}</div>
                            <div style="color: #6b7280; font-size: 0.875rem;">{{ $ulasan->created_at->format('d F Y, H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Ulasan Content -->
        <div style="margin-bottom: 2rem;">
            <h3 style="font-size: 1.125rem; font-weight: 600; color: #2d3748; margin-bottom: 1rem;">Ulasan:</h3>
            <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #3b82f6;">
                <p style="color: #2d3748; line-height: 1.6; margin: 0;">{{ $ulasan->Ulasan }}</p>
            </div>
        </div>
        
        <!-- Actions -->
        <div style="display: flex; gap: 1rem; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
            <a href="{{ route('ulasan.index') }}" style="background: #6b7280; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.875rem;">← Kembali</a>
            
            @if($ulasan->UserID === Auth::id() || Auth::user()->isAdmin() || Auth::user()->isPetugas())
                <a href="{{ route('ulasan.edit', $ulasan->UlasanID) }}" style="background: #f59e0b; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.875rem;">Edit Ulasan</a>
                
                <form action="{{ route('ulasan.destroy', $ulasan->UlasanID) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin hapus ulasan ini?')" style="background: #ef4444; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-size: 0.875rem;">Hapus Ulasan</button>
                </form>
            @endif
        </div>
        
    </div>
</div>
@endsection