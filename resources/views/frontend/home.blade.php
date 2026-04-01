@extends('layouts.frontend')

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda - Desa Malasari')</title>

    <!-- ✅ FAVICON LOGO DESA -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-desa.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-desa.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-desa.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>

@section('content')
<!-- Hero Section dengan Animasi -->
<div class="relative overflow-hidden">
    <div class="relative min-h-[600px] flex items-center">
        <!-- Background Image dengan Overlay -->
        <div class="absolute inset-0 z-0">
            <!-- Gambar Background -->
            <img src="{{ asset('images/hero-bg.png') }}"
                 alt="Desa Malasari Background"
                 class="w-full h-full object-cover">

            <!-- Overlay Gradient (Hijau dengan opacity) -->
            <div class="absolute inset-0 bg-gradient-to-r from-emerald-900/50 via-green-800/60 to-emerald-900/50"></div>

            <!-- Pattern Overlay (Opsional - untuk tekstur) -->
            <div class="absolute inset-0 opacity-10 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
        </div>

        <!-- Content -->
        <div class="container mx-auto px-6 py-24 relative z-10">
            <div class="max-w-4xl mx-auto text-center text-white">
                <div class="inline-block mb-4 px-4 py-1.5 bg-white/20 backdrop-blur-sm rounded-full text-sm font-medium animate-pulse border border-white/30">
                    ✨ Selamat Datang di Portal Resmi
                </div>
                <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight drop-shadow-lg">
                    Desa Malasari<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-200 to-green-200">
                        Menuju Desa Mandiri
                    </span>
                </h1>
                <p class="text-xl text-white/95 mb-10 leading-relaxed drop-shadow-md">
                    Portal Informasi dan Pelayanan Publik Desa yang Transparan, Akuntabel, dan Berkelanjutan
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/profil" class="bg-white text-emerald-700 px-8 py-4 rounded-full font-bold text-lg hover:shadow-2xl hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2">
                        <span>🏛️</span> Jelajahi Profil
                    </a>
                    <a href="/idm" class="glass-effect text-white border-2 border-white/30 px-8 py-4 rounded-full font-bold text-lg hover:bg-white/20 hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2">
                        <span>📊</span> Lihat Perkembangan IDM
                    </a>
                </div>
            </div>
        </div>

        <!-- Wave Separator -->
        <div class="absolute bottom-0 left-0 right-0 z-10">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120" class="w-full h-auto">
                <path fill="#f9fafb" fill-opacity="1" d="M0,64L48,69.3C96,75,192,85,288,80C384,75,480,53,576,48C672,43,768,53,864,58.7C960,64,1056,64,1152,58.7C1248,53,1344,43,1392,37.3L1440,32L1440,120L1392,120C1344,120,1248,120,1152,120C1056,120,960,120,864,120C768,120,672,120,576,120C480,120,384,120,288,120C192,120,96,120,48,120L0,120Z"></path>
            </svg>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="container mx-auto px-6 -mt-16 relative z-20">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl shadow-xl p-6 hover-lift border-l-4 border-indigo-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium mb-1">Penduduk</p>
                    <p class="text-3xl font-bold text-gray-800">2,450</p>
                </div>
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-2xl">
                    👥
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-6 hover-lift border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium mb-1">KK</p>
                    <p class="text-3xl font-bold text-gray-800">680</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-2xl">
                    🏠
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-6 hover-lift border-l-4 border-pink-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium mb-1">RT/RW</p>
                    <p class="text-3xl font-bold text-gray-800">12/4</p>
                </div>
                <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center text-2xl">
                    📍
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-6 hover-lift border-l-4 border-cyan-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium mb-1">Status IDM</p>
                    <p class="text-2xl font-bold text-gray-800">Maju</p>
                </div>
                <div class="w-12 h-12 bg-cyan-100 rounded-xl flex items-center justify-center text-2xl">
                    ⭐
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Info Cards Section -->
<div class="container mx-auto px-6 py-20">
    <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-gray-800 mb-4">Informasi Desa</h2>
        <div class="w-20 h-1 gradient-primary mx-auto rounded-full"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Card 1 -->
        <div class="group bg-white rounded-3xl shadow-lg overflow-hidden hover-lift cursor-pointer">
            <div class="h-48 bg-gradient-to-r from-emerald-600 to-green-600 flex items-center justify-center text-6xl group-hover:scale-110 transition-transform duration-500">
                👨‍💼
            </div>
            <div class="p-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-3">Kepala Desa</h3>
                <p class="text-gray-600 mb-4">{{ $profil->nama_kepala_desa ?? 'Belum tersedia' }}</p>
                <div class="flex items-center text-indigo-600 font-semibold">
                    <span>Selengkapnya</span>
                    <span class="ml-2 group-hover:translate-x-2 transition-transform">→</span>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="group bg-white rounded-3xl shadow-lg overflow-hidden hover-lift cursor-pointer">
            <div class="h-48 bg-gradient-to-r from-green-500 to-teal-500 flex items-center justify-center text-6xl group-hover:scale-110 transition-transform duration-500">
                📍
            </div>
            <div class="p-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-3">Lokasi</h3>
                <p class="text-gray-600 mb-4">{{ $profil->alamat_kantor ?? 'Desa Malasari, Kec. Nanggung, Kabupaten Bogor' }}</p>
                <a href="https://maps.app.goo.gl/Vbhjgf82dWJGrVgR8" target="_blank" class="inline-flex items-center text-teal-600 font-semibold hover:text-teal-700 transition-colors">
                    <span>Lihat di Peta</span>
                    <span class="ml-2 group-hover:translate-x-2 transition-transform">→</span>
                </a>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="group bg-white rounded-3xl shadow-lg overflow-hidden hover-lift cursor-pointer">
            <div class="h-48 bg-gradient-to-r from-teal-500 to-cyan-500 flex items-center justify-center text-6xl group-hover:scale-110 transition-transform duration-500">
                📞
            </div>
            <div class="p-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-3">Kontak Kami</h3>
                <p class="text-gray-600 mb-4">{{ $profil->telepon ?? 'Belum tersedia' }}</p>
                <div class="flex items-center text-cyan-600 font-semibold">
                    <span>Hubungi</span>
                    <span class="ml-2 group-hover:translate-x-2 transition-transform">→</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Berita Section -->
<div class="bg-gray-100 py-20">
    <div class="container mx-auto px-6">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-4xl font-bold text-gray-800 mb-2">Berita Terkini</h2>
                <div class="w-20 h-1 gradient-primary rounded-full"></div>
            </div>
            <a href="/berita" class="hidden md:block text-emerald-600 font-semibold hover:text-emerald-700 transition-colors">
                Lihat Semua Berita →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($beritas as $berita)
            <article class="group bg-white rounded-3xl shadow-lg overflow-hidden hover-lift">
                <div class="relative overflow-hidden h-56">
                    @if($berita->gambar)
                    <img src="{{ asset('storage/' . $berita->gambar) }}"
                         alt="{{ $berita->judul }}"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                    <div class="w-full h-full gradient-primary flex items-center justify-center">
                        <span class="text-white text-6xl">📰</span>
                    </div>
                    @endif
                    <div class="absolute top-4 left-4">
                        <span class="bg-white/90 backdrop-blur-sm px-4 py-1.5 rounded-full text-sm font-semibold text-emerald-600">
                            {{ \Carbon\Carbon::parse($berita->tanggal_publikasi)->format('d M Y') }}
                        </span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2 group-hover:text-emerald-600 transition-colors">
                        {{ $berita->judul }}
                    </h3>
                    <p class="text-gray-600 text-sm line-clamp-3 mb-4">
                        {{ strip_tags($berita->konten) }}
                    </p>
                    <a href="#" class="inline-flex items-center text-emerald-600 font-semibold hover:text-emerald-700 transition-colors">
                        Baca Selengkapnya
                        <span class="ml-2 group-hover:translate-x-2 transition-transform">→</span>
                    </a>
                </div>
            </article>
            @empty
            <div class="col-span-3 text-center py-16">
                <div class="text-6xl mb-4">📭</div>
                <p class="text-gray-500 text-lg">Belum ada berita tersedia</p>
            </div>
            @endforelse
        </div>

        <div class="mt-8 text-center md:hidden">
            <a href="/berita" class="inline-block bg-white text-emerald-600 px-8 py-3 rounded-full font-semibold shadow-lg hover:shadow-xl transition-all">
                Lihat Semua Berita
            </a>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="container mx-auto px-6 py-20">
    <div class="bg-gradient-to-r from-emerald-600 to-green-600 rounded-3xl p-12 text-center text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-64 h-64 rounded-full bg-white blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-64 h-64 rounded-full bg-white blur-3xl"></div>
        </div>
        <div class="relative z-10">
            <h2 class="text-4xl font-bold mb-4">Ingin Mengetahui Lebih Lanjut?</h2>
            <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">
                Kunjungi kantor desa kami atau hubungi nomor yang tersedia untuk informasi lebih lanjut
            </p>
            <a href="/profil" class="inline-block bg-white text-indigo-600 px-10 py-4 rounded-full font-bold text-lg hover:shadow-2xl hover:scale-105 transition-all duration-300">
                Jelajahi Profil Desa
            </a>
        </div>
    </div>
</div>
@endsection
