<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Perpustakaan Digital</title>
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
            <li><a href="{{ route('about') }}" class="text-white/80 hover:text-white transition text-lg">About</a></li>
            <li><a href="{{ route('contact') }}" class="text-white font-bold text-lg">Contact</a></li>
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
        <h1 class="text-4xl font-bold mb-6 text-[#0a1f44]">Hubungi Kami</h1>
        
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Contact Info -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-2xl font-bold mb-6 text-[#0a1f44]">Informasi Kontak</h2>
                
                <div class="space-y-4">
                    <div class="flex items-start gap-4">
                        <div class="text-2xl">📍</div>
                        <div>
                            <h3 class="font-bold text-[#0a1f44] mb-1">Alamat</h3>
                            <p class="text-slate-600">Jl. Pendidikan No. 123<br>Jakarta, Indonesia</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="text-2xl">📧</div>
                        <div>
                            <h3 class="font-bold text-[#0a1f44] mb-1">Email</h3>
                            <p class="text-slate-600">info@perpustakaan.com</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="text-2xl">📞</div>
                        <div>
                            <h3 class="font-bold text-[#0a1f44] mb-1">Telepon</h3>
                            <p class="text-slate-600">+62 21 1234 5678</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="text-2xl">⏰</div>
                        <div>
                            <h3 class="font-bold text-[#0a1f44] mb-1">Jam Operasional</h3>
                            <p class="text-slate-600">Senin - Jumat: 08:00 - 17:00<br>Sabtu: 09:00 - 15:00</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-2xl font-bold mb-6 text-[#0a1f44]">Kirim Pesan</h2>
                
                <form class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Nama</label>
                        <input type="text" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-[#0a1f44]" placeholder="Nama Anda">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                        <input type="email" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-[#0a1f44]" placeholder="email@example.com">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Pesan</label>
                        <textarea rows="4" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-[#0a1f44]" placeholder="Tulis pesan Anda..."></textarea>
                    </div>
                    
                    <button type="submit" class="w-full bg-[#0a1f44] text-white px-6 py-3 rounded-lg font-semibold hover:bg-[#12306b] transition">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

</body>
</html>
