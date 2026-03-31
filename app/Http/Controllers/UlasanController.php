<?php

namespace App\Http\Controllers;

use App\Models\UlasanBuku;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin() || $user->isPetugas()) {
            // Admin dan petugas bisa lihat semua ulasan
            $ulasan = UlasanBuku::with(['user', 'buku'])->latest()->paginate(10);
        } else {
            // User biasa hanya bisa lihat ulasan mereka sendiri
            $ulasan = UlasanBuku::where('UserID', $user->id)
                ->with(['user', 'buku'])
                ->latest()
                ->paginate(10);
        }
        
        return view('ulasan.index', compact('ulasan'));
    }

    public function create(Request $request)
    {
        $bukus = Buku::all();
        $selectedBukuId = $request->query('buku_id');
        return view('ulasan.create', compact('bukus', 'selectedBukuId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'BukuID' => 'required|exists:buku,BukuID',
            'Rating' => 'required|integer|min:1|max:5',
            'Ulasan' => 'required|string|max:1000',
        ]);

        UlasanBuku::create([
            'UserID' => Auth::id(),
            'BukuID' => $request->BukuID,
            'Rating' => $request->Rating,
            'Ulasan' => $request->Ulasan,
        ]);

        return redirect()->route('ulasan.index')->with('success', 'Ulasan berhasil ditambahkan');
    }

    public function show($id)
    {
        $ulasan = UlasanBuku::with(['user', 'buku'])->findOrFail($id);
        return view('ulasan.show', compact('ulasan'));
    }

    public function edit($id)
    {
        $ulasan = UlasanBuku::findOrFail($id);
        $bukus = Buku::all();
        
        // Hanya user yang membuat ulasan atau admin/petugas yang bisa edit
        if ($ulasan->UserID !== Auth::id() && !Auth::user()->isAdmin() && !Auth::user()->isPetugas()) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit ulasan ini.');
        }
        
        return view('ulasan.edit', compact('ulasan', 'bukus'));
    }

    public function update(Request $request, $id)
    {
        $ulasan = UlasanBuku::findOrFail($id);
        
        // Hanya user yang membuat ulasan atau admin/petugas yang bisa update
        if ($ulasan->UserID !== Auth::id() && !Auth::user()->isAdmin() && !Auth::user()->isPetugas()) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit ulasan ini.');
        }

        $request->validate([
            'BukuID' => 'required|exists:buku,BukuID',
            'Rating' => 'required|integer|min:1|max:5',
            'Ulasan' => 'required|string|max:1000',
        ]);

        $ulasan->update([
            'BukuID' => $request->BukuID,
            'Rating' => $request->Rating,
            'Ulasan' => $request->Ulasan,
        ]);

        return redirect()->route('ulasan.index')->with('success', 'Ulasan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $ulasan = UlasanBuku::findOrFail($id);
        
        // Hanya user yang membuat ulasan atau admin/petugas yang bisa hapus
        if ($ulasan->UserID !== Auth::id() && !Auth::user()->isAdmin() && !Auth::user()->isPetugas()) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus ulasan ini.');
        }
        
        $ulasan->delete();

        return redirect()->route('ulasan.index')->with('success', 'Ulasan berhasil dihapus');
    }
}