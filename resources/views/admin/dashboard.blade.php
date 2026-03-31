@extends('layouts.sidebar', ['sidebarColor' => '#4f46e5'])

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('sidebar-menu')
<div class="menu-section">
    <div class="menu-label">Main</div>
    <a href="{{ route('admin.dashboard') }}" class="menu-item {{ Request::is('admin/dashboard') ? 'active' : '' }}">
        <span class="menu-icon">🏠</span>
        <span>Dashboard</span>
    </a>
</div>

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
    <a href="{{ route('admin.petugas.index') }}" class="menu-item {{ Request::is('admin/petugas*') ? 'active' : '' }}">
        <span class="menu-icon">👨‍💼</span>
        <span>Kelola Petugas</span>
    </a>
</div>

<div class="menu-section">
    <div class="menu-label">User Management</div>
    <a href="{{ route('admin.users.index') }}" class="menu-item {{ Request::is('admin/users*') ? 'active' : '' }}">
        <span class="menu-icon">👥</span>
        <span>Kelola User</span>
    </a>
</div>

<div class="menu-section">
    <div class="menu-label">Transactions</div>
    <a href="{{ route('peminjaman.index') }}" class="menu-item {{ Request::is('peminjaman*') ? 'active' : '' }}">
        <span class="menu-icon">📋</span>
        <span>Peminjaman</span>
    </a>
</div>

<div class="menu-section">
    <div class="menu-label">Reports</div>
    <a href="{{ route('laporan.index') }}" class="menu-item {{ Request::is('laporan*') ? 'active' : '' }}">
        <span class="menu-icon">📊</span>
        <span>Laporan</span>
    </a>
</div>
@endsection

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Total Buku</div>
                <div class="stat-value">{{ \App\Models\Buku::count() }}</div>
            </div>
            <div class="stat-icon" style="background: #eef2ff; color: #4f46e5;">
                📚
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Total User</div>
                <div class="stat-value">{{ \App\Models\User::where('role', 'user')->count() }}</div>
            </div>
            <div class="stat-icon" style="background: #dbeafe; color: #3b82f6;">
                👥
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Total Petugas</div>
                <div class="stat-value">{{ \App\Models\User::where('role', 'petugas')->count() }}</div>
            </div>
            <div class="stat-icon" style="background: #fef3c7; color: #f59e0b;">
                👨‍💼
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">Menunggu Konfirmasi</div>
                <div class="stat-value">{{ \App\Models\Peminjaman::where('status_konfirmasi', 'pending')->count() }}</div>
            </div>
            <div class="stat-icon" style="background: #fee2e2; color: #ef4444;">
                ⏳
            </div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-top: 1.5rem;">
    <div style="background: white; border-radius: 12px; padding: 1.5rem; border: 1px solid #e2e8f0;">
        <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem; color: #1a202c;">Quick Actions</h3>
        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
            <a href="{{ route('buku.create') }}" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #f7fafc; border-radius: 8px; text-decoration: none; color: #4a5568; transition: all 0.2s;">
                <span style="font-size: 1.25rem;">📚</span>
                <span style="font-weight: 500;">Tambah Buku Baru</span>
            </a>
            <a href="{{ route('admin.petugas.create') }}" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #f7fafc; border-radius: 8px; text-decoration: none; color: #4a5568; transition: all 0.2s;">
                <span style="font-size: 1.25rem;">👨‍💼</span>
                <span style="font-weight: 500;">Tambah Petugas</span>
            </a>
            <a href="{{ route('peminjaman.index') }}" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #f7fafc; border-radius: 8px; text-decoration: none; color: #4a5568; transition: all 0.2s;">
                <span style="font-size: 1.25rem;">📋</span>
                <span style="font-weight: 500;">Kelola Peminjaman</span>
            </a>
            <a href="{{ route('laporan.index') }}" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #f7fafc; border-radius: 8px; text-decoration: none; color: #4a5568; transition: all 0.2s;">
                <span style="font-size: 1.25rem;">📊</span>
                <span style="font-weight: 500;">Cetak Laporan</span>
            </a>
        </div>
    </div>
    
    <div style="background: white; border-radius: 12px; padding: 1.5rem; border: 1px solid #e2e8f0;">
        <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem; color: #1a202c;">Statistik Peminjaman</h3>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 0.75rem; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #718096; font-size: 0.875rem;">Sedang Dipinjam</span>
                <span style="font-weight: 600; color: #1a202c;">{{ \App\Models\Peminjaman::where('StatusPeminjaman', 'dipinjam')->count() }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 0.75rem; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #718096; font-size: 0.875rem;">Sudah Dikembalikan</span>
                <span style="font-weight: 600; color: #1a202c;">{{ \App\Models\Peminjaman::where('StatusPeminjaman', 'dikembalikan')->count() }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="color: #718096; font-size: 0.875rem;">Total Peminjaman</span>
                <span style="font-weight: 600; color: #1a202c;">{{ \App\Models\Peminjaman::count() }}</span>
            </div>
        </div>
    </div>
</div>
@endsection