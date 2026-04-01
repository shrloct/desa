<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="lg:ml-64 min-h-screen bg-gray-50">

        <!-- Top Bar -->
        <div class="bg-white border-b border-gray-200 px-8 py-4">
            <h2 class="text-2xl font-bold text-gray-800">📋 Kelola Listing Data</h2>
        </div>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <!-- Header -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Daftar Data</h3>
                        <p class="text-sm text-gray-500">Kelola data umum desa: penduduk, potensi, APBDes, dll</p>
                    </div>
                    <a href="{{ route('admin.listing.create') }}" class="inline-flex items-center bg-emerald-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-emerald-700 transition-all hover:shadow-lg">
                        <span class="mr-2">➕</span> Tambah Data
                    </a>
                </div>

                <!-- Success Message -->
                @if(session('success'))
                <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 px-4 py-3 rounded-lg mb-6">
                    ✅ {{ session('success') }}
                </div>
                @endif

                <!-- Filter by Category -->
                <div class="mb-6 flex flex-wrap gap-2">
                    @php $categories = \App\Models\Listing::distinct()->pluck('kategori'); @endphp
                    @foreach($categories as $cat)
                    <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full text-sm font-medium">
                        {{ $cat }}
                    </span>
                    @endforeach
                </div>

                <!-- Table -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl">
                    <div class="p-6">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="border-b border-gray-200 bg-gray-50">
                                        <th class="py-3 px-4 font-semibold text-gray-700">Kategori</th>
                                        <th class="py-3 px-4 font-semibold text-gray-700">Judul</th>
                                        <th class="py-3 px-4 font-semibold text-gray-700">Deskripsi</th>
                                        <th class="py-3 px-4 font-semibold text-gray-700">Lampiran</th>
                                        <th class="py-3 px-4 font-semibold text-gray-700 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($listings as $item)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="py-3 px-4">
                                            <span class="inline-flex px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full text-xs font-medium">
                                                {{ $item->kategori }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 font-medium">{{ $item->judul }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-600 line-clamp-2 max-w-xs">
                                            {{ Str::limit($item->deskripsi, 100) }}
                                        </td>
                                        <td class="py-3 px-4">
                                            @if($item->file_lampiran)
                                            <a href="{{ asset('storage/' . $item->file_lampiran) }}" target="_blank" class="text-emerald-600 hover:underline text-sm flex items-center gap-1">
                                                📎 Buka file
                                            </a>
                                            @else
                                            <span class="text-gray-400 text-sm">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <!-- ✅ listing = listing (sama), jadi bisa pakai model object -->
                                                <a href="{{ route('admin.listing.edit', $item) }}" class="text-emerald-600 hover:text-emerald-700 text-sm font-medium">
                                                    ✏️ Edit
                                                </a>
                                                <form action="{{ route('admin.listing.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">
                                                        🗑️ Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-gray-500">
                                            <div class="text-4xl mb-2">📭</div>
                                            <p>Belum ada data listing</p>
                                            <a href="{{ route('admin.listing.create') }}" class="text-emerald-600 hover:underline mt-2 inline-block">Tambah data pertama</a>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">{{ $listings->links() }}</div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
