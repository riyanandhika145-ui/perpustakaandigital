<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        // Statistik umum
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::count();
        $peminjamanAktif = Peminjaman::where('StatusPeminjaman', 'dipinjam')->count();
        $totalUser = User::where('role', 'user')->count();

        // Buku paling banyak dipinjam
        $bukuPopuler = Buku::withCount('peminjaman')
            ->orderBy('peminjaman_count', 'desc')
            ->take(5)
            ->get();

        // Peminjaman per bulan (6 bulan terakhir)
        $peminjamanPerBulan = Peminjaman::select(
                DB::raw('MONTH(TanggalPeminjaman) as bulan'),
                DB::raw('YEAR(TanggalPeminjaman) as tahun'),
                DB::raw('COUNT(*) as total')
            )
            ->where('TanggalPeminjaman', '>=', now()->subMonths(6))
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->get();

        return view('laporan.index', compact(
            'totalBuku',
            'totalPeminjaman',
            'peminjamanAktif',
            'totalUser',
            'bukuPopuler',
            'peminjamanPerBulan'
        ));
    }

    public function export(Request $request)
    {
        $type = $request->input('type', 'buku');
        
        if ($type == 'buku') {
            $data = Buku::with('kategoris')->get();
            $pdf = Pdf::loadView('laporan.pdf-buku', compact('data'));
            return $pdf->download('Laporan_Buku_' . date('Y-m-d') . '.pdf');
            
        } elseif ($type == 'peminjaman') {
            $data = Peminjaman::with(['user', 'buku'])->get();
            $pdf = Pdf::loadView('laporan.pdf-peminjaman', compact('data'));
            return $pdf->download('Laporan_Peminjaman_' . date('Y-m-d') . '.pdf');
            
        } elseif ($type == 'user') {
            $data = User::where('role', 'user')->get();
            $pdf = Pdf::loadView('laporan.pdf-user', compact('data'));
            return $pdf->download('Laporan_User_' . date('Y-m-d') . '.pdf');
        }
        
        return back()->with('error', 'Tipe laporan tidak valid');
    }
}
