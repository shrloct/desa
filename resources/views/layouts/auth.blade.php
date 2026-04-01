<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Desa Malasari') }} - Authentication</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50">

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

                <a href="/" class="text-gray-700 hover:text-emerald-600 font-medium transition-colors flex items-center gap-2">
                    <span>🏠</span>
                    <span class="hidden sm:inline">Beranda</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Auth Content -->
    <div class="min-h-screen flex items-center justify-center pt-24 pb-12">
        <div class="w-full max-w-md px-6">

            <!-- Auth Card -->
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">

                <!-- Header dengan Gradient -->
                <div class="bg-gradient-to-r from-emerald-600 to-green-600 px-8 py-8 text-center relative overflow-hidden">
                    <!-- Background Pattern -->
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute -top-12 -left-12 w-32 h-32 rounded-full bg-white blur-2xl"></div>
                        <div class="absolute -bottom-12 -right-12 w-32 h-32 rounded-full bg-white blur-2xl"></div>
                    </div>

                    <!-- Logo -->
                    <div class="relative z-10">
                        <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl mx-auto mb-4 flex items-center justify-center shadow-lg border border-white/30">
                            <img src="{{ asset('images/logo-desa.png') }}" alt="Logo" class="w-12 h-12 object-contain" onerror="this.parentElement.innerHTML='<span style=\'font-size: 2rem;\'>🏛️</span>'">
                        </div>
                        <h1 class="text-2xl font-bold text-white mb-1">Desa Malasari</h1>
                        <p class="text-white/80 text-sm">Kabupaten Bogor</p>
                    </div>
                </div>

                <!-- Form Content -->
                <div class="p-8">
                    {{ $slot }}
                </div>
            </div>

            <!-- Footer Info -->
            <div class="mt-8 text-center text-sm text-gray-500">
                <p>&copy; {{ date('Y') }} Pemerintah Desa Malasari</p>
                <p class="text-xs mt-1">Portal Informasi dan Pelayanan Publik Desa</p>
            </div>

        </div>
    </div>

</body>
</html>
