@extends('layouts.dashboard')

@section('title', 'Data Buku')

@section('content')
<div class="content-card bg-white p-3 rounded-3 shadow-sm">
    <h2 class="fw-bold">Data Buku</h2>
    <p>Berikut daftar buku yang tersedia beserta detailnya.</p>

    <a href="{{ route('books.create') }}" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Tambah Buku
    </a>

    <div class="table-responsive">
        <table class="table align-middle table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Judul Buku</th>
                    <th>Kategori</th>
                    <th>Pengarang</th>
                    <th>Tahun Terbit</th>
                    <th>Deskripsi</th>
                    <th>Cover</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $key => $book)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->category->name ?? '-' }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->year ?? '-' }}</td>
                    <td>{{ Str::limit($book->description, 50) }}</td>
                    <td>
                        @if($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" class="img-thumbnail" style="width: 60px; height: 80px;">
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin hapus buku ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach

                @if($books->isEmpty())
                <tr>
                    <td colspan="8" class="text-center">Belum ada buku.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
