<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::with('kategoris')->paginate(10);
        return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        $kategoris = KategoriBuku::all();
        return view('buku.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Judul' => 'required|string|max:255',
            'Penulis' => 'required|string|max:255',
            'Penerbit' => 'required|string|max:255',
            'TahunTerbit' => 'required|integer|min:1900|max:' . date('Y'),
            'stok' => 'required|integer|min:0',
            'kategoris' => 'required|array',
            'cover' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $data = $request->only(['Judul', 'Penulis', 'Penerbit', 'TahunTerbit', 'stok']);

        // Handle cover upload
        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/covers'), $filename);
            $data['cover'] = $filename;
        }

        $buku = Buku::create($data);
        $buku->kategoris()->attach($request->kategoris);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function show($id)
    {
        $buku = Buku::with(['kategoris', 'ulasan.user'])->findOrFail($id);
        $averageRating = $buku->averageRating();
        return view('buku.show', compact('buku', 'averageRating'));
    }

    public function edit($id)
    {
        $buku = Buku::with('kategoris')->findOrFail($id);
        $kategoris = KategoriBuku::all();
        return view('buku.edit', compact('buku', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Judul' => 'required|string|max:255',
            'Penulis' => 'required|string|max:255',
            'Penerbit' => 'required|string|max:255',
            'TahunTerbit' => 'required|integer|min:1900|max:' . date('Y'),
            'stok' => 'required|integer|min:0',
            'kategoris' => 'required|array',
            'cover' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $buku = Buku::findOrFail($id);
        $data = $request->only(['Judul', 'Penulis', 'Penerbit', 'TahunTerbit', 'stok']);

        // Handle cover upload
        if ($request->hasFile('cover')) {
            // Delete old cover if exists
            if ($buku->cover && file_exists(public_path('images/covers/' . $buku->cover))) {
                unlink(public_path('images/covers/' . $buku->cover));
            }

            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/covers'), $filename);
            $data['cover'] = $filename;
        }

        $buku->update($data);
        $buku->kategoris()->sync($request->kategoris);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diupdate');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        
        // Delete cover image if exists
        if ($buku->cover && file_exists(public_path('images/covers/' . $buku->cover))) {
            unlink(public_path('images/covers/' . $buku->cover));
        }
        
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus');
    }
}
