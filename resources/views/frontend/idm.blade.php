@extends('layouts.frontend')

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IDM - Indeks Desa Membangun')</title>

    <!-- ✅ FAVICON LOGO DESA -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-desa.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-desa.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-desa.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>

@section('content')
<div class="bg-white p-8 rounded-lg shadow">
    <h1 class="text-3xl font-bold mb-6 border-l-4 border-blue-600 pl-4">Indeks Desa Membangun</h1>

    @if($dataIdm->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-blue-50 text-blue-800">
                    <th class="p-3 border">Tahun</th>
                    <th class="p-3 border">Sosial</th>
                    <th class="p-3 border">Ekonomi</th>
                    <th class="p-3 border">Ekologi</th>
                    <th class="p-3 border">Nilai IDM</th>
                    <th class="p-3 border">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dataIdm as $data)
                <tr class="hover:bg-gray-50 border-b">
                    <td class="p-3">{{ $data->tahun }}</td>
                    <td class="p-3">{{ $data->indeks_sosial }}</td>
                    <td class="p-3">{{ $data->indeks_ekonomi }}</td>
                    <td class="p-3">{{ $data->indeks_ekologi }}</td>
                    <td class="p-3 font-bold text-blue-600">{{ number_format($data->nilai_idm, 2) }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-xs text-white {{ $data->status_desa == 'Mandiri' ? 'bg-green-500' : 'bg-blue-500' }}">
                            {{ $data->status_desa }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p class="text-gray-500">Belum ada data IDM.</p>
    @endif
</div>
@endsection
