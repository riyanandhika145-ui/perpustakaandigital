<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Book House - Perpustakaan Digital</title>

    <!-- TAILWIND CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body class="bg-white text-gray-800">

<!-- ================= NAVBAR ================= -->
<nav class="bg-white shadow-sm">
    <div class="max-w-6xl mx-auto px-6 py-4">
        <div class="flex justify-between items-center">
            
            <!-- LOGO -->
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                    <span class="text-white text-xl">📚</span>
                </div>
                <span class="text-xl font-bold text-gray-900">E-Book House</span>
            </div>

            <!-- MENU -->
            <ul class="hidden md:flex items-center gap-8">
                <li><a href="{{ route('landing') }}" class="text-gray-900 font-medium hover:text-blue-600 transition">Home</a></li>
                <li><a href="{{ route('about') }}" class="text-gray-600 hover:text-blue-600 transition">About</a></li>
                <li><a href="{{ route('contact') }}" class="text-gray-600 hover:text-blue-600 transition">Contact</a></li>
            </ul>

            <!-- AUTH BUTTON -->
            @auth
                <a href="{{ 
                    Auth::user()->isAdmin() ? route('admin.dashboard') :
                    (Auth::user()->isPetugas() ? route('petugas.dashboard') :
                    route('user.dashboard')) 
                }}"
                   class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-6 py-2.5 rounded-lg font-medium hover:shadow-lg transition">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-6 py-2.5 rounded-lg font-medium hover:shadow-lg transition">
                    Login
                </a>
            @endauth

        </div>
    </div>
</nav>

<!-- ================= HERO SECTION ================= -->
<section class="relative bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 overflow-hidden">
    <!-- Decorative circles -->
    <div class="absolute top-20 right-20 w-72 h-72 bg-blue-200 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-pulse"></div>
    <div class="absolute bottom-20 left-20 w-72 h-72 bg-purple-200 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-pulse" style="animation-delay: 1s;"></div>
    
    <div class="relative max-w-6xl mx-auto px-6 py-24 text-center">
        
        <div class="inline-block mb-4">
            <span class="bg-white/80 backdrop-blur-sm text-blue-600 px-4 py-2 rounded-full text-sm font-semibold shadow-sm">
                📚 Perpustakaan Digital Modern
            </span>
        </div>
        
        <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6 leading-tight">
            Baca Tanpa Batas,<br/>
            <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Belajar Tanpa Henti</span>
        </h1>
        
        <p class="text-lg text-gray-600 mb-10 max-w-2xl mx-auto">
            Akses ribuan koleksi buku digital berkualitas. Kapan saja, di mana saja, untuk siapa saja.
        </p>
        
        <div class="flex flex-wrap gap-4 justify-center">
            @auth
                <a href="{{ 
                    Auth::user()->isAdmin() ? route('admin.dashboard') :
                    (Auth::user()->isPetugas() ? route('petugas.dashboard') :
                    route('user.dashboard')) 
                }}"
                   class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-4 rounded-xl font-semibold hover:shadow-xl transition transform hover:scale-105">
                    Ke Dashboard →
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-4 rounded-xl font-semibold hover:shadow-xl transition transform hover:scale-105">
                    Mulai Membaca →
                </a>
                <a href="{{ route('register') }}"
                   class="bg-white text-gray-700 px-8 py-4 rounded-xl font-semibold border-2 border-gray-200 hover:border-gray-300 hover:shadow-lg transition">
                    Daftar Gratis
                </a>
            @endauth
        </div>
        
        <!-- Stats -->
        <div class="grid grid-cols-3 gap-8 max-w-2xl mx-auto mt-16">
            <div class="bg-white/60 backdrop-blur-sm rounded-xl p-4 shadow-sm">
                <div class="text-3xl font-bold text-blue-600">10K+</div>
                <div class="text-sm text-gray-600">Koleksi Buku</div>
            </div>
            <div class="bg-white/60 backdrop-blur-sm rounded-xl p-4 shadow-sm">
                <div class="text-3xl font-bold text-purple-600">5K+</div>
                <div class="text-sm text-gray-600">Pembaca Aktif</div>
            </div>
            <div class="bg-white/60 backdrop-blur-sm rounded-xl p-4 shadow-sm">
                <div class="text-3xl font-bold text-pink-600">50+</div>
                <div class="text-sm text-gray-600">Kategori</div>
            </div>
        </div>
        
    </div>
</section>

<!-- ================= FEATURES SECTION ================= -->
<section class="bg-white py-20">
    <div class="max-w-6xl mx-auto px-6">
        
        <div class="text-center mb-14">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3">Kenapa Memilih E-Book House?</h2>
            <p class="text-gray-600">Platform perpustakaan digital dengan berbagai keunggulan</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            
            <!-- Feature 1 -->
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg">
                    <span class="text-3xl">📚</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Koleksi Lengkap</h3>
                <p class="text-gray-600">Ribuan buku dari berbagai kategori untuk mendukung pembelajaran Anda.</p>
            </div>
            
            <!-- Feature 2 -->
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg">
                    <span class="text-3xl">⏰</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Akses 24/7</h3>
                <p class="text-gray-600">Baca kapan saja dan di mana saja tanpa batasan waktu.</p>
            </div>
            
            <!-- Feature 3 -->
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-gradient-to-br from-pink-500 to-pink-600 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg">
                    <span class="text-3xl">🔒</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Aman & Terpercaya</h3>
                <p class="text-gray-600">Data Anda aman dengan sistem keamanan terbaik.</p>
            </div>
            
        </div>
    </div>
</section>

<!-- ================= KOLEKSI BUKU ================= -->
<section class="bg-gray-50 py-20">
    <div class="max-w-6xl mx-auto px-6">

        <!-- JUDUL -->
        <div class="text-center mb-14">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3">Koleksi Buku Pilihan</h2>
            <p class="text-gray-600">Jelajahi berbagai buku berkualitas untuk menambah wawasan Anda</p>
        </div>

        <!-- GRID KOLEKSI -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- CARD 1 -->
            <div class="card-hover bg-white rounded-xl overflow-hidden shadow-md">
                <div class="h-48 bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                    <span class="text-7xl">💻</span>
                </div>
                <div class="p-5">
                    <span class="inline-block bg-blue-100 text-blue-700 text-xs font-semibold px-3 py-1 rounded-full mb-3">Teknologi</span>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Dasar Pemrograman</h3>
                    <p class="text-gray-600 text-sm">Buku pengantar konsep pemrograman modern.</p>
                </div>
            </div>

            <!-- CARD 2 -->
            <div class="card-hover bg-white rounded-xl overflow-hidden shadow-md">
                <div class="h-48 bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center">
                    <span class="text-7xl">⏱️</span>
                </div>
                <div class="p-5">
                    <span class="inline-block bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full mb-3">Produktivitas</span>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Manajemen Waktu</h3>
                    <p class="text-gray-600 text-sm">Strategi mengatur waktu secara efektif.</p>
                </div>
            </div>

            <!-- CARD 3 -->
            <div class="card-hover bg-white rounded-xl overflow-hidden shadow-md">
                <div class="h-48 bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center">
                    <span class="text-7xl">🌐</span>
                </div>
                <div class="p-5">
                    <span class="inline-block bg-purple-100 text-purple-700 text-xs font-semibold px-3 py-1 rounded-full mb-3">Digital</span>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Literasi Digital</h3>
                    <p class="text-gray-600 text-sm">Panduan bijak menghadapi era digital.</p>
                </div>
            </div>

            <!-- CARD 4 -->
            <div class="card-hover bg-white rounded-xl overflow-hidden shadow-md">
                <div class="h-48 bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center">
                    <span class="text-7xl">⚡</span>
                </div>
                <div class="p-5">
                    <span class="inline-block bg-orange-100 text-orange-700 text-xs font-semibold px-3 py-1 rounded-full mb-3">Motivasi</span>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Motivasi Belajar</h3>
                    <p class="text-gray-600 text-sm">Bangun semangat belajar sepanjang hayat.</p>
                </div>
            </div>

        </div>

        <!-- BUTTON -->
        <div class="text-center mt-12">
            @auth
                <a href="{{ route('buku.index') }}" class="inline-block bg-gradient-to-r from-blue-500 to-purple-600 text-white px-10 py-4 rounded-xl font-semibold hover:shadow-xl transition transform hover:scale-105">
                    Lihat Semua Koleksi →
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-block bg-gradient-to-r from-blue-500 to-purple-600 text-white px-10 py-4 rounded-xl font-semibold hover:shadow-xl transition transform hover:scale-105">
                    Login untuk Lihat Koleksi →
                </a>
            @endauth
        </div>

    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="bg-gray-900 text-white py-12">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid md:grid-cols-4 gap-8 mb-8">
            
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                        <span class="text-xl">📚</span>
                    </div>
                    <span class="text-lg font-bold">E-Book House</span>
                </div>
                <p class="text-gray-400 text-sm">Perpustakaan digital untuk semua kalangan.</p>
            </div>
            
            <div>
                <h4 class="font-bold mb-3">Menu</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="{{ route('landing') }}" class="hover:text-white transition">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white transition">About</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold mb-3">Kategori</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li>Fiksi</li>
                    <li>Non-Fiksi</li>
                    <li>Teknologi</li>
                    <li>Sains</li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold mb-3">Kontak</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li>Email: info@ebookhouse.com</li>
                    <li>Telp: (021) 1234-5678</li>
                </ul>
            </div>
            
        </div>
        
        <div class="border-t border-gray-800 pt-6 text-center text-gray-400 text-sm">
            <p>&copy; 2026 E-Book House. All rights reserved.</p>
        </div>
    </div>
</footer>

</body>
</html>
