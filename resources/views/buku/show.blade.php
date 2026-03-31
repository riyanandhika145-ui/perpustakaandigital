@extends('layouts.sidebar', ['sidebarColor' => Auth::user()->isAdmin() ? '#4f46e5' : (Auth::user()->isPetugas() ? '#059669' : '#7c3aed')])

@section('title', 'Detail Buku')
@section('page-title', 'Detail Buku')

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
    <a href="{{ route('buku.index') }}" class="menu-item active">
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
<div style="max-width: 900px;">
    <div style="background: white; border-radius: 12px; padding: 2rem; border: 1px solid #e2e8f0; margin-bottom: 1.5rem;">
        <div style="display: grid; grid-template-columns: auto 1fr; gap: 2rem; margin-bottom: 2rem;">
            <div>
                @if($buku->cover)
                    <img src="{{ asset('images/covers/' . $buku->cover) }}" alt="{{ $buku->Judul }}" style="width: 200px; height: 300px; object-fit: cover; border-radius: 12px; border: 2px solid #e2e8f0; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                @else
                    <div style="width: 200px; height: 300px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 4rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">📚</div>
                @endif
            </div>
            
            <div>
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                    <div>
                        <h2 style="font-size: 1.875rem; font-weight: 700; color: #1a202c; margin-bottom: 0.5rem;">{{ $buku->Judul }}</h2>
                        <p style="color: #718096; font-size: 1.125rem;">oleh {{ $buku->Penulis }}</p>
                    </div>
                    @if(Auth::user()->isAdmin() || Auth::user()->isPetugas())
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('buku.edit', $buku->BukuID) }}" style="background: #f59e0b; color: white; padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-weight: 500; font-size: 0.875rem;">Edit</a>
                            <form action="{{ route('buku.destroy', $buku->BukuID) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin hapus buku ini?')" style="background: #ef4444; color: white; padding: 0.5rem 1rem; border-radius: 8px; border: none; cursor: pointer; font-weight: 500; font-size: 0.875rem;">Hapus</button>
                            </form>
                        </div>
                    @endif
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
                    <div>
                        <div style="color: #718096; font-size: 0.875rem; margin-bottom: 0.25rem;">Penerbit</div>
                        <div style="color: #1a202c; font-weight: 600;">{{ $buku->Penerbit }}</div>
                    </div>
                    <div>
                        <div style="color: #718096; font-size: 0.875rem; margin-bottom: 0.25rem;">Tahun Terbit</div>
                        <div style="color: #1a202c; font-weight: 600;">{{ $buku->TahunTerbit }}</div>
                    </div>
                    <div>
                        <div style="color: #718096; font-size: 0.875rem; margin-bottom: 0.25rem;">Stok Tersedia</div>
                        <div style="color: #1a202c; font-weight: 600;">
                            @if($buku->stok > 0)
                                <span style="color: #10b981;">{{ $buku->stok }} buku</span>
                            @else
                                <span style="color: #ef4444;">Habis</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <div style="color: #718096; font-size: 0.875rem; margin-bottom: 0.25rem;">Rating</div>
                        <div style="color: #1a202c; font-weight: 600;">
                            @if($averageRating)
                                ⭐ {{ number_format($averageRating, 1) }} / 5
                            @else
                                Belum ada rating
                            @endif
                        </div>
                    </div>
                </div>

                <div style="margin-top: 2rem;">
                    <div style="color: #718096; font-size: 0.875rem; margin-bottom: 0.5rem;">Kategori</div>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        @foreach($buku->kategoris as $kategori)
                            <span style="background: #dbeafe; color: #1e40af; padding: 0.375rem 0.875rem; border-radius: 12px; font-size: 0.875rem; font-weight: 500;">
                                {{ $kategori->NamaKategori }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div style="padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
            <a href="{{ route('buku.index') }}" style="background: #6b7280; color: white; padding: 0.625rem 1.25rem; border-radius: 8px; text-decoration: none; font-weight: 500; font-size: 0.875rem; display: inline-block;">Kembali ke Daftar Buku</a>
        </div>
    </div>

    @if($buku->ulasan->count() > 0)
        <div style="background: white; border-radius: 12px; padding: 2rem; border: 1px solid #e2e8f0;">
            <h3 style="font-size: 1.25rem; font-weight: 700; color: #1a202c; margin-bottom: 1.5rem;">Ulasan Buku</h3>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                @foreach($buku->ulasan as $ulasan)
                    <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px; border-left: 3px solid #3b82f6;">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                            <div style="font-weight: 600; color: #1a202c;">{{ $ulasan->user->name }}</div>
                            <div style="color: #f59e0b; font-weight: 600;">⭐ {{ $ulasan->Rating }}/5</div>
                        </div>
                        <p style="color: #4a5568; font-size: 0.875rem; line-height: 1.5;">{{ $ulasan->Ulasan }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
