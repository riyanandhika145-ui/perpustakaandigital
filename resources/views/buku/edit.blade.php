@extends('layouts.sidebar', ['sidebarColor' => Auth::user()->isAdmin() ? '#4f46e5' : '#059669'])

@section('title', 'Edit Buku')
@section('page-title', 'Edit Buku')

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
@endsection

@section('content')
<div style="max-width: 800px;">
    <div style="background: white; border-radius: 12px; padding: 2rem; border: 1px solid #e2e8f0;">
        <form action="{{ route('buku.update', $buku->BukuID) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2d3748;">Cover Buku</label>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    @if($buku->cover)
                        <div>
                            <img src="{{ asset('images/covers/' . $buku->cover) }}" alt="Current Cover" style="max-width: 200px; max-height: 300px; border-radius: 8px; border: 2px solid #e2e8f0;">
                            <div style="color: #718096; font-size: 0.75rem; margin-top: 0.5rem;">Cover saat ini</div>
                        </div>
                    @endif
                    <input type="file" name="cover" id="cover" accept="image/*" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem;">
                    <div id="preview" style="display: none;">
                        <img id="preview-image" src="" alt="Preview" style="max-width: 200px; max-height: 300px; border-radius: 8px; border: 2px solid #e2e8f0;">
                        <div style="color: #718096; font-size: 0.75rem; margin-top: 0.5rem;">Preview cover baru</div>
                    </div>
                </div>
                <div style="color: #718096; font-size: 0.75rem; margin-top: 0.5rem;">Format: JPG, JPEG, PNG, WEBP (Max: 2MB). Kosongkan jika tidak ingin mengubah cover.</div>
                @error('cover')
                    <div style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2d3748;">Judul Buku *</label>
                <input type="text" name="Judul" value="{{ old('Judul', $buku->Judul) }}" required style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem;">
                @error('Judul')
                    <div style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2d3748;">Penulis *</label>
                <input type="text" name="Penulis" value="{{ old('Penulis', $buku->Penulis) }}" required style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem;">
                @error('Penulis')
                    <div style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2d3748;">Penerbit *</label>
                <input type="text" name="Penerbit" value="{{ old('Penerbit', $buku->Penerbit) }}" required style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem;">
                @error('Penerbit')
                    <div style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2d3748;">Tahun Terbit *</label>
                <input type="number" name="TahunTerbit" value="{{ old('TahunTerbit', $buku->TahunTerbit) }}" min="1900" max="{{ date('Y') }}" required style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem;">
                @error('TahunTerbit')
                    <div style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2d3748;">Stok Buku *</label>
                <input type="number" name="stok" value="{{ old('stok', $buku->stok) }}" min="0" required style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem;">
                <div style="color: #718096; font-size: 0.75rem; margin-top: 0.5rem;">Jumlah stok buku yang tersedia</div>
                @error('stok')
                    <div style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #2d3748;">Kategori * (Pilih minimal 1)</label>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 0.75rem;">
                    @foreach($kategoris as $kategori)
                        <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem; background: #f8f9fa; border-radius: 8px; cursor: pointer; border: 2px solid transparent; transition: all 0.2s;">
                            <input type="checkbox" name="kategoris[]" value="{{ $kategori->KategoriID }}" 
                                {{ in_array($kategori->KategoriID, $buku->kategoris->pluck('KategoriID')->toArray()) ? 'checked' : '' }}
                                style="width: 18px; height: 18px; cursor: pointer;">
                            <span style="font-weight: 500; color: #2d3748; font-size: 0.875rem;">{{ $kategori->NamaKategori }}</span>
                        </label>
                    @endforeach
                </div>
                @error('kategoris')
                    <div style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 1rem; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                <button type="submit" style="background: #3b82f6; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-size: 0.875rem;">Update Buku</button>
                <a href="{{ route('buku.index') }}" style="background: #6b7280; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.875rem; display: inline-block;">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('cover').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').style.display = 'block';
            document.getElementById('preview-image').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
});
</script>
@endsection
