@extends('layouts.frontend')

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Berita - Desa Malasari')</title>

    <!-- ✅ FAVICON LOGO DESA -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-desa.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-desa.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-desa.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>

@section('content')
<div class="bg-white p-8 rounded-lg shadow">
    <h1 class="text-3xl font-bold mb-6 border-l-4 border-blue-600 pl-4">Berita Desa</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($beritas as $berita)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            @if($berita->gambar)
            <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full h-48 object-cover">
            @else
            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                <span class="text-gray-400">No Image</span>
            </div>
            @endif
            <div class="p-4">
                <h3 class="font-bold text-lg mb-2">{{ $berita->judul }}</h3>
                <p class="text-sm text-gray-500 mb-3">{{ \Carbon\Carbon::parse($berita->tanggal_publikasi)->format('d F Y') }}</p>
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center py-8 text-gray-500">
            Belum ada berita tersedia
        </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $beritas->links() }}
    </div>
</div>
@endsection
