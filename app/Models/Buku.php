<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';
    protected $primaryKey = 'BukuID';

    protected $fillable = [
        'Judul',
        'Penulis',
        'Penerbit',
        'TahunTerbit',
        'stok',
        'cover',
    ];

    public function kategoris()
    {
        return $this->belongsToMany(KategoriBuku::class, 'kategoribuku_relasi', 'BukuID', 'KategoriID');
    }

    public function ulasan()
    {
        return $this->hasMany(UlasanBuku::class, 'BukuID');
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'BukuID');
    }

    public function koleksiPribadi()
    {
        return $this->hasMany(KoleksiPribadi::class, 'BukuID');
    }

    public function averageRating()
    {
        return $this->ulasan()->avg('Rating');
    }
}
