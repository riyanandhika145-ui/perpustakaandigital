@extends('layouts.sidebar', ['sidebarColor' => '#7c3aed'])

@section('title', 'Pinjam Buku')
@section('page-title', 'Pinjam Buku')

@section('sidebar-menu')
<div class="menu-section">
    <div class="menu-label">Main</div>
    <a href="{{ route('user.dashboard') }}" class="menu-item">
        <span class="menu-icon">🏠</span>
        <span>Dashboard</span>
    </a>
</div>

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
    <a href="{{ route('peminjaman.create') }}" class="menu-item active">
        <span class="menu-icon">➕</span>
        <span>Pinjam Buku</span>
    </a>
    <a href="{{ route('peminjaman.index') }}" class="menu-item">
        <span class="menu-icon">📋</span>
        <span>Riwayat Pinjam</span>
    </a>
</div>
@endsection

@section('content')
<div style="max-width: 600px;">
    <div style="background: white; border-radius: 12px; padding: 2rem; border: 1px solid #e2e8f0;">
        @if($errors->any())
            <div style="background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2d3748;">Pilih Buku *</label>
                <select name="BukuID" id="bukuSelect" required style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem; background: white;">
                    <option value="">-- Pilih Buku --</option>
                    @foreach($bukus as $buku)
                        <option value="{{ $buku->BukuID }}" data-stok="{{ $buku->stok }}" {{ $buku->stok == 0 ? 'disabled' : '' }}>
                            {{ $buku->Judul }} - {{ $buku->Penulis }} 
                            @if($buku->stok > 0)
                                (Stok: {{ $buku->stok }})
                            @else
                                (Habis)
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('BukuID')
                    <div style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2d3748;">Jumlah Buku *</label>
                <input type="number" name="jumlah" id="jumlahInput" value="1" min="1" max="1" required style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem;">
                <div id="stokInfo" style="color: #718096; font-size: 0.75rem; margin-top: 0.5rem;">Pilih buku terlebih dahulu</div>
                @error('jumlah')
                    <div style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2d3748;">Tanggal Peminjaman *</label>
                <input type="date" name="TanggalPeminjaman" value="{{ date('Y-m-d') }}" required style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem;">
                @error('TanggalPeminjaman')
                    <div style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 1rem; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                <button type="submit" style="background: #10b981; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-size: 0.875rem;">Pinjam Buku</button>
                <a href="{{ route('peminjaman.index') }}" style="background: #6b7280; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.875rem; display: inline-block;">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('bukuSelect').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const stok = selectedOption.getAttribute('data-stok');
    const jumlahInput = document.getElementById('jumlahInput');
    const stokInfo = document.getElementById('stokInfo');
    
    if (stok && stok > 0) {
        jumlahInput.max = stok;
        jumlahInput.value = 1;
        stokInfo.textContent = 'Stok tersedia: ' + stok + ' buku';
        stokInfo.style.color = '#10b981';
    } else {
        jumlahInput.max = 1;
        jumlahInput.value = 1;
        stokInfo.textContent = 'Pilih buku terlebih dahulu';
        stokInfo.style.color = '#718096';
    }
});
</script>
@endsection
