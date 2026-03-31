<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin() || $user->isPetugas()) {
            $peminjaman = Peminjaman::with(['user', 'buku'])->latest()->paginate(10);
        } else {
            $peminjaman = Peminjaman::where('UserID', $user->id)
                ->with('buku')
                ->latest()
                ->paginate(10);
        }

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $bukus = Buku::all();
        return view('peminjaman.create', compact('bukus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'BukuID' => 'required|exists:buku,BukuID',
            'jumlah' => 'required|integer|min:1',
            'TanggalPeminjaman' => 'required|date',
        ]);

        $buku = Buku::findOrFail($request->BukuID);

        // Cek apakah stok mencukupi
        if ($buku->stok < $request->jumlah) {
            return back()->withErrors(['jumlah' => 'Stok buku tidak mencukupi. Stok tersedia: ' . $buku->stok]);
        }

        // Cek apakah user sudah pernah meminjam buku yang sama dan belum dikembalikan
        $existingPeminjaman = Peminjaman::where('UserID', Auth::id())
            ->where('BukuID', $request->BukuID)
            ->whereIn('StatusPeminjaman', ['pending', 'dipinjam'])
            ->first();

        if ($existingPeminjaman) {
            return back()->withErrors(['BukuID' => 'Anda sudah meminjam buku ini. Kembalikan terlebih dahulu sebelum meminjam lagi.']);
        }

        // Buat peminjaman dengan status pending (menunggu konfirmasi)
        $peminjaman = Peminjaman::create([
            'UserID' => Auth::id(),
            'BukuID' => $request->BukuID,
            'jumlah' => $request->jumlah,
            'TanggalPeminjaman' => $request->TanggalPeminjaman,
            'StatusPeminjaman' => 'pending',
            'status_konfirmasi' => 'pending',
        ]);

        // Redirect ke halaman cetak bukti peminjaman
        return redirect()->route('peminjaman.bukti', $peminjaman->PeminjamanID);
    }

    // Cetak bukti peminjaman
    public function bukti($id)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->findOrFail($id);
        
        // Hanya user yang meminjam atau admin/petugas yang bisa lihat
        if ($peminjaman->UserID !== Auth::id() && !Auth::user()->isAdmin() && !Auth::user()->isPetugas()) {
            abort(403, 'Anda tidak memiliki akses untuk melihat bukti ini.');
        }
        
        return view('peminjaman.bukti', compact('peminjaman'));
    }

    // Konfirmasi peminjaman (Admin & Petugas)
    public function konfirmasi($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $buku = Buku::findOrFail($peminjaman->BukuID);

        // Cek stok lagi saat konfirmasi
        if ($buku->stok < $peminjaman->jumlah) {
            return back()->with('error', 'Stok buku tidak mencukupi. Stok tersedia: ' . $buku->stok);
        }

        // Kurangi stok buku
        $buku->decrement('stok', $peminjaman->jumlah);

        // Update status
        $peminjaman->update([
            'StatusPeminjaman' => 'dipinjam',
            'status_konfirmasi' => 'disetujui',
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dikonfirmasi. Stok berkurang ' . $peminjaman->jumlah . ' buku.');
    }

    // Tolak peminjaman (Admin & Petugas)
    public function tolak($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([
            'StatusPeminjaman' => 'ditolak',
            'status_konfirmasi' => 'ditolak',
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman ditolak.');
    }

    // User ajukan pengembalian
    public function ajukanPengembalian($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Hanya user yang meminjam yang bisa ajukan pengembalian
        if ($peminjaman->UserID !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        // Update status menjadi menunggu konfirmasi pengembalian
        $peminjaman->update([
            'StatusPeminjaman' => 'menunggu_pengembalian',
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Pengajuan pengembalian berhasil. Menunggu konfirmasi admin/petugas.');
    }

    // Admin/Petugas konfirmasi pengembalian
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Kembalikan stok buku
        $buku = Buku::findOrFail($peminjaman->BukuID);
        $buku->increment('stok', $peminjaman->jumlah);
        
        $peminjaman->update([
            'TanggalPengembalian' => now(),
            'StatusPeminjaman' => 'dikembalikan',
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Buku berhasil dikembalikan. Stok bertambah ' . $peminjaman->jumlah . ' buku.');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus');
    }
}
