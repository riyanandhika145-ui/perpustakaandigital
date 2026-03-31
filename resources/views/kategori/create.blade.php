@extends('layouts.sidebar', ['sidebarColor' => Auth::user()->isAdmin() ? '#4f46e5' : '#059669'])

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori Baru')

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
<div style="max-width: 600px;">
    <div style="background: white; border-radius: 12px; padding: 2rem; border: 1px solid #e2e8f0;">
        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2d3748;">Nama Kategori *</label>
                <input type="text" name="NamaKategori" value="{{ old('NamaKategori') }}" placeholder="Contoh: Fiksi, Non-Fiksi, Sejarah" required style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem;">
                @error('NamaKategori')
                    <div style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 1rem; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                <button type="submit" style="background: #10b981; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-size: 0.875rem;">Simpan Kategori</button>
                <a href="{{ route('kategori.index') }}" style="background: #6b7280; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.875rem; display: inline-block;">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
