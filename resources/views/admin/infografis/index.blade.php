<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="lg:ml-64 min-h-screen bg-gray-50">

        <!-- Top Bar -->
        <div class="bg-white border-b border-gray-200 px-8 py-4">
            <h2 class="text-2xl font-bold text-gray-800">📈 Kelola Infografis</h2>
        </div>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <!-- Header -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Daftar Infografis</h3>
                        <p class="text-sm text-gray-500">Kelola gambar infografis untuk ditampilkan di halaman publik</p>
                    </div>
                    <a href="{{ route('admin.infografis.create') }}" class="inline-flex items-center bg-emerald-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-emerald-700 transition-all hover:shadow-lg">
                        <span class="mr-2">➕</span> Tambah Infografis
                    </a>
                </div>

                <!-- Success Message -->
                @if(session('success'))
                <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 px-4 py-3 rounded-lg mb-6">
                    ✅ {{ session('success') }}
                </div>
                @endif

                <!-- Grid Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($infografis as $item)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                        <!-- Image Preview -->
                        <div class="relative h-48 bg-gray-100">
                            @if($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover">
                            @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <span class="text-4xl">🖼️</span>
                            </div>
                            @endif
                            <!-- Order Badge -->
                            <div class="absolute top-3 right-3 bg-emerald-600 text-white text-xs font-bold px-3 py-1 rounded-full">
                                Urutan: {{ $item->urutan }}
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-4">
                            <h4 class="font-bold text-gray-800 mb-2 line-clamp-1">{{ $item->judul }}</h4>
                            <p class="text-sm text-gray-600 line-clamp-2 mb-4">{{ $item->deskripsi ?? 'Tidak ada deskripsi' }}</p>

                            <!-- Actions -->
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-500">{{ $item->created_at->format('d M Y') }}</span>
                                <div class="flex gap-2">
                                    <!-- ✅ Pass model object, bukan ID -->
                                    <a href="{{ route('admin.infografis.edit', $item) }}" class="text-emerald-600 hover:text-emerald-700 text-sm font-medium">
                                        ✏️ Edit
                                    </a>
                                    <form action="{{ route('admin.infografis.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus infografis ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-12 bg-white rounded-xl shadow">
                        <div class="text-5xl mb-4">📭</div>
                        <p class="text-gray-500 mb-4">Belum ada infografis</p>
                        <a href="{{ route('admin.infografis.create') }}" class="inline-flex items-center bg-emerald-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-emerald-700">
                            Tambah Infografis Pertama
                        </a>
                    </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $infografis->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
