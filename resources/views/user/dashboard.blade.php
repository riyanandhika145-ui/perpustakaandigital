@extends('layouts.sidebar', ['sidebarColor' => '#7c3aed'])

@section('title', 'User Dashboard')
@section('page-title', 'Dashboard')

@section('sidebar-menu')
<div class="menu-section">
    <div class="menu-label">Main</div>
    <a href="{{ route('user.dashboard') }}" class="menu-item {{ Request::is('user/dashboard') ? 'active' : '' }}">
        <span class="menu-icon">🏠</span>
        <span>Dashboard</span>
    </a>
</div>

<div class="menu-section">
    <div class="menu-label">Library</div>
    <a href="{{ route('buku.index') }}" class="menu-item {{ Request::is('buku') && !Request::is('buku/*') ? 'active' : '' }}">
        <span class="menu-icon">📚</span>
        <span>Lihat Buku</span>
    </a>
    <a href="{{ route('kategori.index') }}" class="menu-item {{ Request::is('kategori') && !Request::is('kategori/*') ? 'active' : '' }}">
        <span class="menu-icon">📑</span>
        <span>Lihat Kategori</span>
    </a>
</div>

<div class="menu-section">
    <div class="menu-label">My Activity</div>
    <a href="{{ route('peminjaman.create') }}" class="menu-item {{ Request::is('peminjaman/create') ? 'active' : '' }}">
        <span class="menu-icon">➕</span>
        <span>Pinjam Buku</span>
    </a>
    <a href="{{ route('peminjaman.index') }}" class="menu-item {{ Request::is('peminjaman') ? 'active' : '' }}">
        <span class="menu-icon">📋</span>
        <span>Riwayat Pinjam</span>
    </a>
    <a href="{{ route('ulasan.index') }}" class="menu-item {{ Request::is('ulasan*') ? 'active' : '' }}">
        <span class="menu-icon">⭐</span>
        <span>Ulasan Saya</span>
    </a>
</div>
@endsection

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Buku Tersedia</div>
                <div class="stat-value">{{ \App\Models\Buku::where('stok', '>', 0)->count() }}</div>
            </div>
            <div class="stat-icon" style="background: #ede9fe; color: #7c3aed;">
                📚
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Sedang Dipinjam</div>
                <div class="stat-value">{{ \App\Models\Peminjaman::where('UserID', Auth::id())->where('StatusPeminjaman', 'dipinjam')->count() }}</div>
            </div>
            <div class="stat-icon" style="background: #fef3c7; color: #f59e0b;">
                📋
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Menunggu Konfirmasi</div>
                <div class="stat-value">{{ \App\Models\Peminjaman::where('UserID', Auth::id())->where('status_konfirmasi', 'pending')->count() }}</div>
            </div>
            <div class="stat-icon" style="background: #fee2e2; color: #ef4444;">
                ⏳
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Ulasan Saya</div>
                <div class="stat-value">{{ \App\Models\UlasanBuku::where('UserID', Auth::id())->count() }}</div>
            </div>
            <div class="stat-icon" style="background: #dbeafe; color: #3b82f6;">
                ⭐
            </div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-top: 1.5rem;">
    <div style="background: white; border-radius: 12px; padding: 1.5rem; border: 1px solid #e2e8f0;">
        <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem; color: #1a202c;">Quick Actions</h3>
        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
            <a href="{{ route('buku.index') }}" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #f7fafc; border-radius: 8px; text-decoration: none; color: #4a5568; transition: all 0.2s;">
                <span style="font-size: 1.25rem;">📚</span>
                <span style="font-weight: 500;">Katalog Buku</span>
            </a>
            <a href="{{ route('peminjaman.create') }}" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #f7fafc; border-radius: 8px; text-decoration: none; color: #4a5568; transition: all 0.2s;">
                <span style="font-size: 1.25rem;">➕</span>
                <span style="font-weight: 500;">Pinjam Buku</span>
            </a>
            <a href="{{ route('peminjaman.index') }}" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #f7fafc; border-radius: 8px; text-decoration: none; color: #4a5568; transition: all 0.2s;">
                <span style="font-size: 1.25rem;">📋</span>
                <span style="font-weight: 500;">Riwayat Peminjaman</span>
            </a>
            <a href="{{ route('ulasan.create') }}" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #f7fafc; border-radius: 8px; text-decoration: none; color: #4a5568; transition: all 0.2s;">
                <span style="font-size: 1.25rem;">⭐</span>
                <span style="font-weight: 500;">Tulis Ulasan</span>
            </a>
        </div>
    </div>
    
    @php
        $peminjamanAktif = \App\Models\Peminjaman::where('UserID', Auth::id())
            ->where('StatusPeminjaman', 'dipinjam')
            ->with('buku')
            ->get();
    @endphp

    @if($peminjamanAktif->count() > 0)
        <div style="background: white; border-radius: 12px; padding: 1.5rem; border: 1px solid #e2e8f0;">
            <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem; color: #1a202c;">Buku yang Dipinjam</h3>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                @foreach($peminjamanAktif as $item)
                    <div style="padding: 0.75rem; background: #f7fafc; border-radius: 8px; border-left: 3px solid #7c3aed;">
                        <div style="font-weight: 600; color: #1a202c; margin-bottom: 0.25rem;">{{ $item->buku->Judul }}</div>
                        <div style="font-size: 0.875rem; color: #718096;">{{ $item->buku->Penulis }}</div>
                        <div style="font-size: 0.75rem; color: #a0aec0; margin-top: 0.25rem;">Dipinjam: {{ $item->TanggalPeminjaman->format('d M Y') }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
