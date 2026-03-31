<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    protected $primaryKey = 'PeminjamanID';

    protected $fillable = [
        'UserID',
        'BukuID',
        'jumlah',
        'TanggalPeminjaman',
        'TanggalPengembalian',
        'StatusPeminjaman',
        'status_konfirmasi',
    ];

    protected $casts = [
        'TanggalPeminjaman' => 'date',
        'TanggalPengembalian' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'BukuID');
    }
}
