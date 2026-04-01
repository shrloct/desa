<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Website Desa')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .gradient-primary { background: linear-gradient(135deg, #059669 0%, #10b981 100%); }
        .gradient-secondary { background: linear-gradient(135deg, #34d399 0%, #6ee7b7 100%); }
        .gradient-accent { background: linear-gradient(135deg, #06b6d4 0%, #14b8a6 100%); }
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .hover-lift { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .hover-lift:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm transition-all duration-300" id="navbar">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <a href="/" class="flex items-center space-x-3 group">
                    <img src="{{ asset('images/logo-desa.png') }}" alt="Logo Desa Malasari" class="w-14 h-14 object-contain rounded-xl p-2 flex items-center justify-center group-hover:scale-110 transition-transform shadow-lg">
                    <div>
                        <h1 class="text-xl font-bold text-emerald-800 leading-tight">Desa Malasari</h1>
                        <p class="text-sm text-emerald-600 font-medium">Kabupaten Bogor</p>
                    </div>
                </a>

                <!-- Menu Navigasi -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-gray-700 hover:text-emerald-600 font-medium transition-colors relative group">
                        Beranda
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-emerald-600 transition-all group-hover:w-full"></span>
                    </a>
                    <a href="/profil" class="text-gray-700 hover:text-emerald-600 font-medium transition-colors relative group">
                        Profil
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-emerald-600 transition-all group-hover:w-full"></span>
                    </a>
                    <a href="/idm" class="text-gray-700 hover:text-emerald-600 font-medium transition-colors relative group">
                        IDM
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-emerald-600 transition-all group-hover:w-full"></span>
                    </a>
                    <a href="/berita" class="text-gray-700 hover:text-emerald-600 font-medium transition-colors relative group">
                        Berita
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-emerald-600 transition-all group-hover:w-full"></span>
                    </a>
                    <a href="/listing" class="text-gray-700 hover:text-emerald-600 font-medium transition-colors relative group">
                        Data
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-emerald-600 transition-all group-hover:w-full"></span>
                    </a>
                </div>

                {{-- <!-- Auth Buttons (Login/Logout) -->
                <div class="flex items-center space-x-3">
                    @guest
                        <!-- Jika belum login: tampilkan tombol Login -->
                        <a href="{{ route('login') }}" class="bg-emerald-600 text-white px-6 py-2.5 rounded-full font-semibold hover:bg-emerald-700 hover:shadow-lg hover:scale-105 transition-all duration-300">
                            Login Admin
                        </a>
                    @else
                        <!-- Jika sudah login: tampilkan user info + Logout -->
                        <div class="flex items-center space-x-3">
                            <span class="text-gray-700 font-medium hidden sm:block">
                                👋 {{ Auth::user()->name }}
                            </span>

                            <!-- Tombol Dashboard Admin (hanya jika is_admin = true) -->
                            @if(Auth::user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="text-emerald-600 font-semibold hover:text-emerald-700 transition-colors">
                                Dashboard
                            </a>
                            @endif

                            <!-- Form Logout (WAJIB pakai POST) -->
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-red-600 hover:text-red-700 font-semibold transition-colors">
                                    Logout
                                </button>
                            </form>
                        </div>
                    @endguest
                </div> --}}
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="pt-24">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-emerald-700 to-green-600 text-white mt-20">
        <div class="container mx-auto px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center text-2xl">
                            🏛️
                        </div>
                        <h3 class="text-xl font-bold">Desa Malasari</h3>
                    </div>
                    <p class="text-white/80 text-sm leading-relaxed">
                        Mewujudkan desa yang mandiri, sejahtera, dan berkelanjutan untuk generasi mendatang.
                    </p>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2 text-white/80">
                        <li><a href="/profil" class="hover:text-white transition-colors">Profil Desa</a></li>
                        <li><a href="/idm" class="hover:text-white transition-colors">Indeks IDM</a></li>
                        <li><a href="/berita" class="hover:text-white transition-colors">Berita</a></li>
                        <li><a href="/listing" class="hover:text-white transition-colors">Data Desa</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-4">Kontak</h4>
                    <ul class="space-y-2 text-white/80 text-sm">
                        <li>📍 Desa Malasari, Kec. Nanggung</li>
                        <li>
                            <a href="https://maps.app.goo.gl/Vbhjgf82dWJGrVgR8" target="_blank" class="hover:text-white transition-colors inline-flex items-center gap-1">
                                <span>🗺️</span>
                                <span>Lihat di Google Maps</span>
                            </a>
                        </li>
                        <li>📞 (021) 1234-5678</li>
                        <li>📧 info@desamasalari.bogorkab.go.id</li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-4">Jam Operasional</h4>
                    <ul class="space-y-2 text-white/80 text-sm">
                        <li>Senin - Jumat</li>
                        <li>08.00 - 16.00 WIB</li>
                        <li class="pt-2 text-white/60 text-xs">Kecuali Hari Libur Nasional</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/20 mt-8 pt-8 text-center text-white/60 text-sm">
                <p>&copy; {{ date('Y') }} Pemerintah Desa Malasari. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-md');
            } else {
                navbar.classList.remove('shadow-md');
            }
        });
    </script>
</body>
</html>
