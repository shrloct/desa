<x-app-layout>
    <x-slot name="header" class="hidden">
        <!-- Header disembunyikan karena sudah ada sidebar -->
    </x-slot>

    <!-- Main Content dengan margin kiri untuk sidebar -->
    <div class="lg:ml-64 min-h-screen bg-gradient-to-br from-gray-50 via-white to-emerald-50">

        <!-- Top Bar -->
        <div class="bg-white border-b border-gray-200 px-8 py-4 sticky top-0 z-30 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-gray-800">
                    🎛️ Dashboard
                </h2>
                <div class="text-sm text-gray-500">
                    {{ now()->format('d F Y') }}
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <div class="p-8 space-y-8">

            <!-- 1. Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card: Berita -->
                <div class="group bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border-l-4 border-emerald-500 hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium mb-1">Total Berita</p>
                            <p class="text-3xl font-bold text-gray-800 group-hover:text-emerald-600 transition-colors">{{ $jumlahBerita }}</p>
                        </div>
                        <div class="w-14 h-14 bg-emerald-100 rounded-xl flex items-center justify-center text-2xl group-hover:bg-emerald-200 transition-colors">
                            📰
                        </div>
                    </div>
                </div>

                <!-- Card: IDM -->
                <div class="group bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border-l-4 border-green-500 hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium mb-1">Data IDM</p>
                            <p class="text-3xl font-bold text-gray-800 group-hover:text-green-600 transition-colors">{{ $jumlahIdm }}</p>
                        </div>
                        <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center text-2xl group-hover:bg-green-200 transition-colors">
                            📊
                        </div>
                    </div>
                </div>

                <!-- Card: Infografis -->
                <div class="group bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border-l-4 border-teal-500 hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium mb-1">Infografis</p>
                            <p class="text-3xl font-bold text-gray-800 group-hover:text-teal-600 transition-colors">{{ $jumlahInfografis }}</p>
                        </div>
                        <div class="w-14 h-14 bg-teal-100 rounded-xl flex items-center justify-center text-2xl group-hover:bg-teal-200 transition-colors">
                            📈
                        </div>
                    </div>
                </div>

                <!-- Card: Listing -->
                <div class="group bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border-l-4 border-cyan-500 hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium mb-1">Listing Data</p>
                            <p class="text-3xl font-bold text-gray-800 group-hover:text-cyan-600 transition-colors">{{ $jumlahListing }}</p>
                        </div>
                        <div class="w-14 h-14 bg-cyan-100 rounded-xl flex items-center justify-center text-2xl group-hover:bg-cyan-200 transition-colors">
                            📋
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Menu Cepat Section -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span>⚡</span> Aksi Cepat
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                    <a href="{{ route('admin.berita.create') }}" class="group flex flex-col items-center p-4 rounded-xl bg-emerald-50 hover:bg-emerald-100 transition-all duration-200">
                        <div class="w-12 h-12 bg-emerald-200 rounded-full flex items-center justify-center text-xl mb-3 group-hover:scale-110 transition-transform">
                            ✍️
                        </div>
                        <span class="text-sm font-medium text-gray-700 text-center group-hover:text-emerald-700">Tambah Berita</span>
                    </a>

                    <a href="{{ route('admin.idm.create') }}" class="group flex flex-col items-center p-4 rounded-xl bg-green-50 hover:bg-green-100 transition-all duration-200">
                        <div class="w-12 h-12 bg-green-200 rounded-full flex items-center justify-center text-xl mb-3 group-hover:scale-110 transition-transform">
                            ➕
                        </div>
                        <span class="text-sm font-medium text-gray-700 text-center group-hover:text-green-700">Tambah IDM</span>
                    </a>

                    <a href="{{ route('admin.infografis.create') }}" class="group flex flex-col items-center p-4 rounded-xl bg-teal-50 hover:bg-teal-100 transition-all duration-200">
                        <div class="w-12 h-12 bg-teal-200 rounded-full flex items-center justify-center text-xl mb-3 group-hover:scale-110 transition-transform">
                            🖼️
                        </div>
                        <span class="text-sm font-medium text-gray-700 text-center group-hover:text-teal-700">Tambah Infografis</span>
                    </a>

                    <a href="{{ route('admin.profil.index') }}" class="group flex flex-col items-center p-4 rounded-xl bg-cyan-50 hover:bg-cyan-100 transition-all duration-200">
                        <div class="w-12 h-12 bg-cyan-200 rounded-full flex items-center justify-center text-xl mb-3 group-hover:scale-110 transition-transform">
                            🏛️
                        </div>
                        <span class="text-sm font-medium text-gray-700 text-center group-hover:text-cyan-700">Kelola Profil</span>
                    </a>

                    <a href="/" target="_blank" class="group flex flex-col items-center p-4 rounded-xl bg-gray-50 hover:bg-gray-100 transition-all duration-200">
                        <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-xl mb-3 group-hover:scale-110 transition-transform">
                            🌐
                        </div>
                        <span class="text-sm font-medium text-gray-700 text-center group-hover:text-gray-700">Lihat Website</span>
                    </a>
                </div>
            </div>

            <!-- 3. Grid: IDM Gauge & Berita Terbaru -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- IDM Status Gauge -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                            <span>📊</span> Status IDM Terbaru
                        </h3>
                        <a href="{{ route('admin.idm.index') }}" class="text-sm text-emerald-600 hover:text-emerald-700 font-medium">
                            Lihat Data →
                        </a>
                    </div>
                    <div class="p-6">
                        @if($idmTerbaru)
                        <div class="text-center">
                            <!-- IDM Gauge Visual (Circular Progress) -->
                            <div class="relative w-40 h-40 mx-auto mb-4">
                                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                    <!-- Background Circle -->
                                    <circle cx="50" cy="50" r="40" fill="none" stroke="#e5e7eb" stroke-width="8"/>
                                    <!-- Progress Circle -->
                                    <circle cx="50" cy="50" r="40" fill="none" stroke="#059669" stroke-width="8"
                                            stroke-dasharray="{{ ($idmTerbaru->nilai_idm / 100) * 251.2 }} 251.2"
                                            stroke-linecap="round"
                                            class="transition-all duration-1000"/>
                                </svg>
                                <!-- Center Text -->
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="text-center">
                                        <span class="text-3xl font-bold text-emerald-600">{{ number_format($idmTerbaru->nilai_idm, 1) }}</span>
                                        <p class="text-xs text-gray-500">Nilai IDM</p>
                                    </div>
                                </div>
                            </div>

                            <h4 class="font-semibold text-gray-800 mb-1">Tahun {{ $idmTerbaru->tahun }}</h4>
                            <p class="text-sm text-gray-500 mb-3">Indeks Desa Membangun</p>

                            <!-- Status Badge -->
                            <span class="inline-flex px-4 py-2 rounded-full text-sm font-semibold
                                {{ $idmTerbaru->status_desa == 'Mandiri' ? 'bg-green-100 text-green-800' :
                                   ($idmTerbaru->status_desa == 'Maju' ? 'bg-blue-100 text-blue-800' :
                                   ($idmTerbaru->status_desa == 'Berkembang' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) }}">
                                🏆 {{ $idmTerbaru->status_desa ?? '-' }}
                            </span>

                            <!-- Breakdown -->
                            <div class="grid grid-cols-3 gap-2 mt-6 text-xs">
                                <div class="bg-blue-50 p-3 rounded-xl">
                                    <p class="text-blue-600 font-medium mb-1">👥 Sosial</p>
                                    <p class="font-bold text-lg">{{ $idmTerbaru->indeks_sosial }}</p>
                                </div>
                                <div class="bg-green-50 p-3 rounded-xl">
                                    <p class="text-green-600 font-medium mb-1">💰 Ekonomi</p>
                                    <p class="font-bold text-lg">{{ $idmTerbaru->indeks_ekonomi }}</p>
                                </div>
                                <div class="bg-teal-50 p-3 rounded-xl">
                                    <p class="text-teal-600 font-medium mb-1">🌿 Ekologi</p>
                                    <p class="font-bold text-lg">{{ $idmTerbaru->indeks_ekologi }}</p>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="text-center py-8">
                            <div class="text-5xl mb-3">📊</div>
                            <p class="text-gray-500">Belum ada data IDM</p>
                            <a href="{{ route('admin.idm.create') }}" class="text-emerald-600 hover:underline text-sm mt-2 inline-block">Tambah data IDM pertama</a>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Berita Terbaru -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                            <span>📰</span> Berita Terbaru
                        </h3>
                        <a href="{{ route('admin.berita.index') }}" class="text-sm text-emerald-600 hover:text-emerald-700 font-medium">
                            Lihat Semua →
                        </a>
                    </div>
                    <div class="p-6">
                        @if($beritaTerbaru->count() > 0)
                        <div class="space-y-4">
                            @foreach($beritaTerbaru as $berita)
                            <div class="flex items-start gap-4 p-4 rounded-xl hover:bg-gray-50 transition-colors group">
                                <!-- Thumbnail -->
                                <div class="w-20 h-20 bg-emerald-100 rounded-xl flex items-center justify-center text-2xl flex-shrink-0 overflow-hidden">
                                    @if($berita->gambar)
                                    <img src="{{ asset('storage/' . $berita->gambar) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                    @else
                                    📄
                                    @endif
                                </div>
                                <!-- Content -->
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-semibold text-gray-800 truncate group-hover:text-emerald-600 transition-colors">{{ $berita->judul }}</h4>
                                    <p class="text-sm text-gray-500 mb-2">{{ $berita->tanggal_publikasi?->format('d M Y') }}</p>
                                    <span class="inline-flex px-2 py-1 rounded-lg text-xs font-medium {{ $berita->status == 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $berita->status }}
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-8">
                            <div class="text-5xl mb-3">📭</div>
                            <p class="text-gray-500">Belum ada berita</p>
                            <a href="{{ route('admin.berita.create') }}" class="text-emerald-600 hover:underline text-sm mt-2 inline-block">Tambah berita pertama</a>
                        </div>
                        @endif
                    </div>
                </div>

            </div>

            <!-- Footer Info -->
            <div class="text-center text-sm text-gray-500 pb-4">
                <p>🕐 Terakhir update: {{ now()->format('d M Y H:i') }} WIB</p>
            </div>

        </div>
    </div>
</x-app-layout>
