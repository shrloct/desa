<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan | Desa Malasari</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }

        /* Pulse Animation */
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(16, 185, 129, 0.3); }
            50% { box-shadow: 0 0 40px rgba(16, 185, 129, 0.6); }
        }
        .pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-emerald-50 via-white to-green-50 min-h-screen">

    <!-- Navbar (Same as Frontend) -->
    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <a href="/" class="flex items-center space-x-3 group">
                    <img src="{{ asset('images/logo-desa.png') }}" alt="Logo Desa Malasari" class="w-14 h-14 object-contain rounded-xl p-2 flex items-center justify-center group-hover:scale-110 transition-transform shadow-lg">
                    <div>
                        <h1 class="text-xl font-bold text-emerald-800 leading-tight">Desa Malasari</h1>
                        <p class="text-sm text-emerald-600 font-medium">Kabupaten Bogor</p>
                    </div>
                </a>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-gray-700 hover:text-emerald-600 font-medium transition-colors">Beranda</a>
                    <a href="/profil" class="text-gray-700 hover:text-emerald-600 font-medium transition-colors">Profil</a>
                    <a href="/berita" class="text-gray-700 hover:text-emerald-600 font-medium transition-colors">Berita</a>
                    <a href="/idm" class="text-gray-700 hover:text-emerald-600 font-medium transition-colors">IDM</a>
                </div>

                <a href="/" class="bg-emerald-600 text-white px-6 py-2.5 rounded-full font-semibold hover:bg-emerald-700 hover:shadow-lg hover:scale-105 transition-all duration-300">
                    Kembali
                </a>
            </div>
        </div>
    </nav>

    <!-- 404 Content -->
    <div class="min-h-screen flex items-center justify-center pt-24 pb-12 px-6">
        <div class="max-w-4xl mx-auto text-center">

            <!-- Illustration -->
            <div class="mb-8 float-animation">
                <div class="relative inline-block">
                    <!-- Background Circle -->
                    <div class="absolute inset-0 bg-gradient-to-r from-emerald-200 to-green-200 rounded-full blur-3xl opacity-50 scale-150"></div>

                    <!-- Main Illustration -->
                    <div class="relative bg-white rounded-full w-64 h-64 mx-auto flex items-center justify-center shadow-2xl pulse-glow border-4 border-emerald-100">
                        <div class="text-center">
                            <span class="text-8xl">🏛️</span>
                        </div>
                    </div>

                    <!-- Decorative Elements -->
                    <div class="absolute -top-4 -right-4 w-16 h-16 bg-yellow-300 rounded-full flex items-center justify-center text-2xl shadow-lg">
                        ⭐
                    </div>
                    <div class="absolute -bottom-2 -left-6 w-12 h-12 bg-emerald-300 rounded-full flex items-center justify-center text-xl shadow-lg">
                        🌿
                    </div>
                    <div class="absolute top-1/2 -right-8 w-10 h-10 bg-green-300 rounded-full flex items-center justify-center text-lg shadow-lg">
                        🍃
                    </div>
                </div>
            </div>

            <!-- Error Number -->
            <div class="mb-6">
                <h1 class="text font-bold font-black bg-gradient-to-r from-emerald-600 via-green-600 to-teal-600 bg-clip-text text-transparent drop-shadow-lg">
                    404
                </h1>
            </div>

            <!-- Error Message -->
            <div class="mb-8">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    Oops! Halaman Tidak Ditemukan
                </h2>
                <p class="text-lg text-gray-600 max-w-xl mx-auto leading-relaxed">
                    Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.
                    Mungkin Anda salah mengetik alamat atau halaman telah dihapus.
                </p>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-10 max-w-2xl mx-auto">
                <a href="/" class="group bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border-2 border-emerald-100 hover:border-emerald-300">
                    <div class="text-4xl mb-3 group-hover:scale-110 transition-transform">🏠</div>
                    <h3 class="font-bold text-gray-800 mb-1">Beranda</h3>
                    <p class="text-sm text-gray-500">Kembali ke halaman utama</p>
                </a>

                <a href="/profil" class="group bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border-2 border-green-100 hover:border-green-300">
                    <div class="text-4xl mb-3 group-hover:scale-110 transition-transform">🏛️</div>
                    <h3 class="font-bold text-gray-800 mb-1">Profil Desa</h3>
                    <p class="text-sm text-gray-500">Tentang Desa Malasari</p>
                </a>

                <a href="/berita" class="group bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border-2 border-teal-100 hover:border-teal-300">
                    <div class="text-4xl mb-3 group-hover:scale-110 transition-transform">📰</div>
                    <h3 class="font-bold text-gray-800 mb-1">Berita</h3>
                    <p class="text-sm text-gray-500">Berita terbaru desa</p>
                </a>
            </div>

            <!-- Main CTA Button -->
            <div class="mb-10">
                <a href="/" class="inline-flex items-center gap-3 bg-gradient-to-r from-emerald-600 to-green-600 text-white font-semibold px-10 py-4 rounded-full shadow-lg shadow-emerald-200 hover:shadow-xl hover:shadow-emerald-300 hover:-translate-y-1 transition-all duration-300">
                    <span>🏠</span>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>

            <!-- Search Box (Optional) -->
            <div class="bg-white rounded-2xl shadow-lg p-6 max-w-md mx-auto border border-gray-100">
                <p class="text-sm text-gray-600 mb-4 font-medium">🔍 Cari halaman lain:</p>
                <form action="/berita" method="GET" class="flex gap-2">
                    <input type="text" name="search" placeholder="Cari berita atau informasi..."
                           class="flex-1 border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
                    <button type="submit" class="bg-emerald-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-emerald-700 transition-colors">
                        Cari
                    </button>
                </form>
            </div>

        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-emerald-700 to-green-600 text-white py-8">
        <div class="container mx-auto px-6">
            <div class="text-center">
                <div class="flex items-center justify-center space-x-3 mb-4">
                    <img src="{{ asset('images/logo-desa.png') }}" alt="Logo" class="w-12 h-12 object-contain bg-white/20 rounded-xl p-2">
                    <div class="text-left">
                        <h3 class="text-lg font-bold">Desa Malasari</h3>
                        <p class="text-sm text-white/80">Kabupaten Bogor</p>
                    </div>
                </div>
                <p class="text-white/70 text-sm">
                    &copy; {{ date('Y') }} Pemerintah Desa Malasari. All rights reserved.
                </p>
                <p class="text-white/60 text-xs mt-2">
                    Portal Informasi dan Pelayanan Publik Desa yang Transparan, Akuntabel, dan Berkelanjutan
                </p>
            </div>
        </div>
    </footer>

</body>
</html>
