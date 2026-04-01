@extends('layouts.frontend')

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Data - Desa Malasari')</title>

    <!-- ✅ FAVICON LOGO DESA -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-desa.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-desa.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-desa.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>

@section('content')
<div class="bg-white p-8 rounded-lg shadow">
    <h1 class="text-3xl font-bold mb-6 border-l-4 border-blue-600 pl-4">Data Desa</h1>

    @if($listings->count() > 0)
    <div class="space-y-4">
        @foreach($listings as $item)
        <div class="border rounded-lg p-4 hover:bg-gray-50 transition">
            <h3 class="font-semibold text-gray-800">{{ $item->judul }}</h3>
            <p class="text-sm text-gray-500 mb-2">Kategori: {{ $item->kategori }}</p>
            <p class="text-gray-600">{{ Str::limit($item->deskripsi, 150) }}</p>
            @if($item->file_lampiran)
            <a href="{{ asset('storage/' . $item->file_lampiran) }}" download class="text-blue-600 hover:underline text-sm mt-2 inline-block">
                📥 Download Lampiran
            </a>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <p class="text-gray-500">Belum ada data.</p>
    @endif
</div>
@endsection
