<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server Error | Desa Malasari</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .float-animation { animation: float 3s ease-in-out infinite; }
    </style>
</head>
<body class="bg-gradient-to-br from-red-50 via-white to-orange-50 min-h-screen">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <a href="/" class="flex items-center space-x-3">
                    <img src="{{ asset('images/logo-desa.png') }}" alt="Logo" class="w-14 h-14 object-contain rounded-xl p-2 shadow-lg">
                    <div>
                        <h1 class="text-xl font-bold text-emerald-800">Desa Malasari</h1>
                        <p class="text-sm text-emerald-600 font-medium">Kabupaten Bogor</p>
                    </div>
                </a>
                <a href="/" class="bg-emerald-600 text-white px-6 py-2.5 rounded-full font-semibold hover:bg-emerald-700 transition-all">
                    Kembali
                </a>
            </div>
        </div>
    </nav>

    <!-- 500 Content -->
    <div class="min-h-screen flex items-center justify-center pt-24 pb-12 px-6">
        <div class="max-w-2xl mx-auto text-center">

            <!-- Illustration -->
            <div class="mb-8 float-animation">
                <div class="relative inline-block">
                    <div class="absolute inset-0 bg-gradient-to-r from-red-200 to-orange-200 rounded-full blur-3xl opacity-50 scale-150"></div>
                    <div class="relative bg-white rounded-full w-64 h-64 mx-auto flex items-center justify-center shadow-2xl border-4 border-red-100">
                        <span class="text-8xl">⚠️</span>
                    </div>
                </div>
            </div>

            <!-- Error Number -->
            <h1 class="text-9xl font-black bg-gradient-to-r from-red-600 via-orange-600 to-yellow-600 bg-clip-text text-transparent mb-6">
                500
            </h1>

            <!-- Error Message -->
            <h2 class="text-3xl font-bold text-gray-800 mb-4">
                Oops! Terjadi Kesalahan Server
            </h2>
            <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                Maaf, terjadi kesalahan pada server kami. Tim teknis sedang bekerja untuk memperbaikinya.
                Silakan coba lagi beberapa saat lagi.
            </p>

            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/" class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-green-600 text-white font-semibold px-8 py-4 rounded-full shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <span>🏠</span> Kembali ke Beranda
                </a>
                <a href="/profil" class="inline-flex items-center gap-2 bg-white text-emerald-600 font-semibold px-8 py-4 rounded-full shadow-lg border-2 border-emerald-200 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <span>🏛️</span> Lihat Profil Desa
                </a>
            </div>

        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-emerald-700 to-green-600 text-white py-6">
        <div class="container mx-auto px-6 text-center">
            <p class="text-white/70 text-sm">
                &copy; {{ date('Y') }} Pemerintah Desa Malasari
            </p>
        </div>
    </footer>

</body>
</html>
