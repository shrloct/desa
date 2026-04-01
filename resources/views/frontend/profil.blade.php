@extends('layouts.frontend')

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Profil - Desa Malasari')</title>

    <!-- ✅ FAVICON LOGO DESA -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-desa.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-desa.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-desa.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>

@section('content')
<!-- Header Section -->
<div class="relative bg-gradient-to-r from-emerald-600 to-green-600 text-white py-7 mb-8 overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-white blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-white blur-3xl"></div>
    </div>
    <div class="container mx-auto px-6 relative z-10">
        <h1 class="text-4xl md:text-5xl font-bold mb-2">Profil Desa Malasari</h1>
        <p class="text-lg text-white/90">Kecamatan Nanggung, Kabupaten Bogor, Jawa Barat</p>
    </div>
</div>

<div class="container mx-auto px-6">

    @if($profil)
    <!-- Main Profile Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">

        <!-- Left: Image & Quick Info -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Foto Kantor -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                @if($profil->foto_kantor)
                <img src="{{ asset('storage/' . $profil->foto_kantor) }}"
                     alt="Kantor Desa Malasari"
                     class="w-full h-64 object-cover">
                @else
                <div class="w-full h-64 bg-gradient-to-br from-emerald-100 to-green-100 flex items-center justify-center">
                    <span class="text-6xl">🏛️</span>
                </div>
                @endif
            </div>

            <!-- Quick Info Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6 space-y-4">
                <h3 class="font-bold text-gray-800 border-b pb-2">📋 Informasi Singkat</h3>

                <div class="flex items-start gap-3">
                    <span class="text-xl">👨‍💼</span>
                    <div>
                        <p class="text-sm text-gray-500">Kepala Desa</p>
                        <p class="font-semibold">{{ $profil->nama_kepala_desa }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="text-xl">📍</span>
                    <div>
                        <p class="text-sm text-gray-500">Alamat</p>
                        <p class="font-semibold text-sm">{{ $profil->alamat_kantor }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="text-xl">📞</span>
                    <div>
                        <p class="text-sm text-gray-500">Kontak</p>
                        <p class="font-semibold">{{ $profil->telepon ?? '-' }}</p>
                        <p class="text-sm text-gray-600">{{ $profil->email ?? '-' }}</p>
                    </div>
                </div>

                <!-- Google Maps Button -->
                <a href="https://maps.app.goo.gl/Vbhjgf82dWJGrVgR8" target="_blank"
                   class="block w-full bg-emerald-600 text-white text-center px-4 py-2.5 rounded-lg font-semibold hover:bg-emerald-700 transition-all mt-2">
                    🗺️ Buka di Google Maps
                </a>
            </div>
        </div>

        <!-- Right: Visi Misi & Description -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Visi -->
            <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-emerald-500">
                <h3 class="text-xl font-bold text-gray-800 mb-3 flex items-center gap-2">
                    <span class="text-2xl">🎯</span> Visi Desa
                </h3>
                <p class="text-gray-700 leading-relaxed italic">
                    {{ $profil->visi ?? 'Belum tersedia' }}
                </p>
            </div>

            <!-- Misi -->
            <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-green-500">
                <h3 class="text-xl font-bold text-gray-800 mb-3 flex items-center gap-2">
                    <span class="text-2xl">📋</span> Misi Desa
                </h3>
                <p class="text-gray-700 leading-relaxed">
                    {{ $profil->misi ?? 'Belum tersedia' }}
                </p>
            </div>

            <!-- Tentang Desa (Static Content) -->
            <div class="bg-gradient-to-br from-emerald-50 to-green-50 rounded-2xl p-6">
                <h3 class="text-xl font-bold text-emerald-800 mb-4">🏞️ Tentang Desa Malasari</h3>
                <div class="text-gray-700 space-y-3 leading-relaxed">
                    <p>
                        <strong>Desa Wisata Malasari</strong> terletak di Kecamatan Nanggung, Kabupaten Bogor, Jawa Barat. Dengan luas wilayah mencapai <strong>8.262 hektar</strong>, desa ini menawarkan perpaduan harmonis antara keindahan alam, kekayaan budaya, dan kearifan lokal masyarakat Sunda.
                    </p>
                    <p>
                        Bentang alam Malasari dihiasi oleh persawahan terasering, kebun teh Nirmala Agung, serta berbagai air terjun eksotis. Kawasan ini juga menjadi bagian dari penyangga <strong>Taman Nasional Gunung Halimun Salak (TNGHS)</strong>.
                    </p>
                    <p>
                        Masyarakat Malasari masih kental memegang tradisi agraris dengan upacara adat seperti <strong>Seren Taun</strong> dan <strong>Sedekah Bumi</strong> sebagai wujud syukur atas hasil panen.
                    </p>
                </div>
            </div>

        </div>
    </div>

    <!-- Stats Section -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-12">
        <div class="bg-white rounded-xl shadow-md p-5 text-center border-l-4 border-emerald-500">
            <p class="text-3xl font-bold text-emerald-600">8.262</p>
            <p class="text-sm text-gray-500">Hektar Luas Wilayah</p>
        </div>
        <div class="bg-white rounded-xl shadow-md p-5 text-center border-l-4 border-green-500">
            <p class="text-3xl font-bold text-green-600">12</p>
            <p class="text-sm text-gray-500">Kampung</p>
        </div>
        <div class="bg-white rounded-xl shadow-md p-5 text-center border-l-4 border-teal-500">
            <p class="text-3xl font-bold text-teal-600">TNGHS</p>
            <p class="text-sm text-gray-500">Kawasan Konservasi</p>
        </div>
        <div class="bg-white rounded-xl shadow-md p-5 text-center border-l-4 border-cyan-500">
            <p class="text-3xl font-bold text-cyan-600">⭐</p>
            <p class="text-sm text-gray-500">Desa Wisata</p>
        </div>
    </div>

    <!-- Google Maps Embed -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
        <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
            <span class="text-2xl">🗺️</span> Lokasi Desa
        </h3>
        <div class="rounded-xl overflow-hidden shadow-md">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63399.720004390874!2d106.5078235!3d-6.710817!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e4278c88442db8d%3A0x9f8e96c5b2f6a444!2sMalasari%2C%20Kec.%20Nanggung%2C%20Kabupaten%20Bogor%2C%20Jawa%20Barat!5e0!3m2!1sid!2sid!4v1773189588606!5m2!1sid!2sid"
                width="100%"
                height="350"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                class="rounded-xl">
            </iframe>
        </div>
    </div>

    @else
    <!-- Fallback jika data profil belum diisi admin -->
    <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
        <div class="text-6xl mb-4">🏛️</div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Profil Desa Belum Tersedia</h3>
        <p class="text-gray-600">Silakan hubungi administrator untuk melengkapi data profil desa.</p>
    </div>
    @endif

</div>
@endsection
