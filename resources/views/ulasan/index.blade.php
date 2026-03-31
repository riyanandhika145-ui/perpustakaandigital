@extends('layouts.sidebar', ['sidebarColor' => Auth::user()->isAdmin() ? '#4f46e5' : (Auth::user()->isPetugas() ? '#059669' : '#7c3aed')])

@section('title', 'Data Ulasan')
@section('page-title', 'Kelola Ulasan Buku')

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
    <a href="{{ route('ulasan.index') }}" class="menu-item active">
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
    <a href="{{ route('ulasan.index') }}" class="menu-item active">
        <span class="menu-icon">⭐</span>
        <span>Ulasan Saya</span>
    </a>
</div>
@endif
@endsection

@section('content')
<div style="background: white; border-radius: 12px; padding: 2rem; border: 1px solid #e2e8f0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.5rem; font-weight: 700; color: #1a202c;">
            @if(Auth::user()->isAdmin() || Auth::user()->isPetugas())
                Daftar Semua Ulasan
            @else
                Ulasan Saya
            @endif
        </h2>
        <a href="{{ route('ulasan.create') }}" style="background: #10b981; color: white; padding: 0.625rem 1.25rem; border-radius: 8px; text-decoration: none; font-weight: 500; font-size: 0.875rem;">+ Tulis Ulasan</a>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; border: 1px solid #a7f3d0; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            {{ session('success') }}
        </div>
    @endif

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">No</th>
                    @if(Auth::user()->isAdmin() || Auth::user()->isPetugas())
                        <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Reviewer</th>
                    @endif
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Judul Buku</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Rating</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Ulasan</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Tanggal</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #4a5568;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ulasan as $index => $item)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $ulasan->firstItem() + $index }}</td>
                        @if(Auth::user()->isAdmin() || Auth::user()->isPetugas())
                            <td style="padding: 0.75rem; color: #2d3748; font-weight: 500;">{{ $item->user->name }}</td>
                        @endif
                        <td style="padding: 0.75rem; color: #2d3748; font-weight: 500;">{{ $item->buku->Judul }}</td>
                        <td style="padding: 0.75rem;">
                            <div style="display: flex; align-items: center; gap: 0.25rem;">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $item->Rating)
                                        <span style="color: #fbbf24; font-size: 1.125rem;">⭐</span>
                                    @else
                                        <span style="color: #d1d5db; font-size: 1.125rem;">⭐</span>
                                    @endif
                                @endfor
                                <span style="color: #6b7280; font-size: 0.875rem; margin-left: 0.5rem;">({{ $item->Rating }}/5)</span>
                            </div>
                        </td>
                        <td style="padding: 0.75rem; color: #2d3748; max-width: 300px;">
                            <div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ Str::limit($item->Ulasan, 50) }}
                            </div>
                        </td>
                        <td style="padding: 0.75rem; color: #2d3748;">{{ $item->created_at->format('d/m/Y') }}</td>
                        <td style="padding: 0.75rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('ulasan.show', $item->UlasanID) }}" style="background: #3b82f6; color: white; padding: 0.375rem 0.75rem; border-radius: 6px; text-decoration: none; font-size: 0.875rem; font-weight: 500;">Detail</a>
                                
                                @if($item->UserID === Auth::id() || Auth::user()->isAdmin() || Auth::user()->isPetugas())
                                    <a href="{{ route('ulasan.edit', $item->UlasanID) }}" style="background: #f59e0b; color: white; padding: 0.375rem 0.75rem; border-radius: 6px; text-decoration: none; font-size: 0.875rem; font-weight: 500;">Edit</a>
                                    
                                    <form action="{{ route('ulasan.destroy', $item->UlasanID) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin hapus ulasan ini?')" style="background: #ef4444; color: white; padding: 0.375rem 0.75rem; border-radius: 6px; border: none; cursor: pointer; font-size: 0.875rem; font-weight: 500;">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ Auth::user()->isAdmin() || Auth::user()->isPetugas() ? '7' : '6' }}" style="padding: 2rem; text-align: center; color: #718096;">Tidak ada data ulasan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 1.5rem;">
        {{ $ulasan->links() }}
    </div>
</div>
@endsection