@extends('layout.dashboard')

@section('title', 'Kategori Buku')

@section('content')
<div class="content-card bg-white p-3 rounded-3 shadow-sm">
    <h2 class="fw-bold">Kategori Buku</h2>
    <p>Berikut daftar kategori buku yang tersedia.</p>

    <a href="{{ url('/categories/create') }}" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Tambah Kategori
    </a>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Novel</td>
                    <td>Buku cerita fiksi dan roman</td>
                    <td class="text-end">
                        <a href="#" class="btn btn-sm btn-outline-primary">Edit</a>
                        <a href="#" class="btn btn-sm btn-outline-danger">Hapus</a>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Self Improvement</td>
                    <td>Buku pengembangan diri</td>
                    <td class="text-end">
                        <a href="#" class="btn btn-sm btn-outline-primary">Edit</a>
                        <a href="#" class="btn btn-sm btn-outline-danger">Hapus</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
