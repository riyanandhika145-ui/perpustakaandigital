<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\KategoriBuku;
use App\Models\Buku;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Users
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas',
            'email' => 'petugas@gmail.com',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas',
        ]);

        User::create([
            'name' => 'User',
            'email' => 'user@gmail.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);

        // Kategori Buku
        $kategoris = [
            'Fiksi',
            'Non-Fiksi',
            'Sejarah',
            'Teknologi',
            'Sains',
            'Biografi',
            'Pendidikan',
            'Agama',
        ];

        foreach ($kategoris as $kategori) {
            KategoriBuku::create(['NamaKategori' => $kategori]);
        }

        // Sample Buku
        $bukus = [
            [
                'Judul' => 'Laskar Pelangi',
                'Penulis' => 'Andrea Hirata',
                'Penerbit' => 'Bentang Pustaka',
                'TahunTerbit' => 2005,
                'stok' => 10,
                'kategoris' => [1], // Fiksi
            ],
            [
                'Judul' => 'Bumi Manusia',
                'Penulis' => 'Pramoedya Ananta Toer',
                'Penerbit' => 'Hasta Mitra',
                'TahunTerbit' => 1980,
                'stok' => 8,
                'kategoris' => [1, 3], // Fiksi, Sejarah
            ],
            [
                'Judul' => 'Sapiens',
                'Penulis' => 'Yuval Noah Harari',
                'Penerbit' => 'Penguin Books',
                'TahunTerbit' => 2011,
                'stok' => 15,
                'kategoris' => [2, 3], // Non-Fiksi, Sejarah
            ],
            [
                'Judul' => 'Clean Code',
                'Penulis' => 'Robert C. Martin',
                'Penerbit' => 'Prentice Hall',
                'TahunTerbit' => 2008,
                'stok' => 5,
                'kategoris' => [4], // Teknologi
            ],
            [
                'Judul' => 'A Brief History of Time',
                'Penulis' => 'Stephen Hawking',
                'Penerbit' => 'Bantam Books',
                'TahunTerbit' => 1988,
                'stok' => 12,
                'kategoris' => [5], // Sains
            ],
        ];

        foreach ($bukus as $bukuData) {
            $kategoris = $bukuData['kategoris'];
            unset($bukuData['kategoris']);
            
            $buku = Buku::create($bukuData);
            $buku->kategoris()->attach($kategoris);
        }
    }
}
