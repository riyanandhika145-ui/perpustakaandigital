<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">

<!-- NAVBAR -->
<nav class="bg-[#0a1f44] px-8 py-4">
    <div class="max-w-6xl mx-auto grid grid-cols-[auto_1fr_auto] items-center">
        <div class="flex items-center gap-3">
            <span class="text-white text-xl font-bold">E-Book House</span>
        </div>
        <ul class="flex justify-center items-center gap-12">
            <li><a href="{{ route('landing') }}" class="text-white/80 hover:text-white transition text-lg">Home</a></li>
            <li><a href="{{ route('about') }}" class="text-white font-bold text-lg">About</a></li>
            <li><a href="{{ route('contact') }}" class="text-white/80 hover:text-white transition text-lg">Contact</a></li>
        </ul>
        @auth
            <a href="{{ 
                Auth::user()->isAdmin() ? route('admin.dashboard') :
                (Auth::user()->isPetugas() ? route('petugas.dashboard') :
                route('user.dashboard')) 
            }}" class="flex items-center gap-2 border border-indigo-300 px-5 py-2 rounded-lg text-indigo-100 font-semibold hover:bg-indigo-300 hover:text-[#0a1f44] transition">
                <span>Dashboard</span>
            </a>
        @else
            <a href="{{ route('login') }}" class="flex items-center gap-2 border border-indigo-300 px-5 py-2 rounded-lg text-indigo-100 font-semibold hover:bg-indigo-300 hover:text-[#0a1f44] transition">
                <span>Login</span>
            </a>
        @endauth
    </div>
</nav>

<!-- CONTENT -->
<section class="px-8 py-20">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold mb-6 text-[#0a1f44]">Tentang Kami</h1>
        
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
            <h2 class="text-2xl font-bold mb-4 text-[#0a1f44]">Perpustakaan Digital</h2>
            <p class="text-slate-600 mb-4 leading-relaxed">
                Perpustakaan Digital adalah platform modern yang menyediakan akses mudah ke berbagai koleksi buku digital, 
                artikel, dan materi pembelajaran untuk mendukung literasi dan pendidikan.
            </p>
            <p class="text-slate-600 mb-4 leading-relaxed">
                Kami berkomitmen untuk menyediakan layanan perpustakaan yang berkualitas dengan teknologi terkini, 
                memudahkan pengguna untuk mengakses informasi kapan saja dan di mana saja.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                <div class="text-4xl mb-3">📚</div>
                <h3 class="font-bold text-lg mb-2 text-[#0a1f44]">Koleksi Lengkap</h3>
                <p class="text-slate-600 text-sm">Ribuan buku digital dari berbagai kategori</p>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                <div class="text-4xl mb-3">🌐</div>
                <h3 class="font-bold text-lg mb-2 text-[#0a1f44]">Akses 24/7</h3>
                <p class="text-slate-600 text-sm">Baca kapan saja dan di mana saja</p>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                <div class="text-4xl mb-3">👥</div>
                <h3 class="font-bold text-lg mb-2 text-[#0a1f44]">Komunitas</h3>
                <p class="text-slate-600 text-sm">Bergabung dengan komunitas pembaca</p>
            </div>
        </div>
    </div>
</section>

</body>
</html>
