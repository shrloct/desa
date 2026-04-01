<x-app-layout>
    <x-slot name="header"></x-slot>
    <div class="lg:ml-64 min-h-screen bg-gray-50">

        <!-- Top Bar -->
        <div class="bg-white border-b border-gray-200 px-8 py-4">
            <h2 class="text-2xl font-bold text-gray-800">📊 Kelola Data IDM</h2>
        </div>


        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <!-- Header Section -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Daftar Data IDM</h3>
                        <p class="text-sm text-gray-500">Kelola indeks ketahanan sosial, ekonomi, dan ekologi desa</p>
                    </div>
                    <a href="{{ route('admin.idm.create') }}" class="inline-flex items-center bg-emerald-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-emerald-700 transition-all hover:shadow-lg">
                        <span class="mr-2">➕</span> Tambah Data IDM
                    </a>
                </div>

                <!-- Success Message -->
                @if(session('success'))
                <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
                    <span>✅</span> {{ session('success') }}
                </div>
                @endif

                <!-- Table Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl">
                    <div class="p-6">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="border-b border-gray-200 bg-gray-50">
                                        <th class="py-3 px-4 font-semibold text-gray-700">Tahun</th>
                                        <th class="py-3 px-4 font-semibold text-gray-700">Sosial</th>
                                        <th class="py-3 px-4 font-semibold text-gray-700">Ekonomi</th>
                                        <th class="py-3 px-4 font-semibold text-gray-700">Ekologi</th>
                                        <th class="py-3 px-4 font-semibold text-gray-700">Nilai IDM</th>
                                        <th class="py-3 px-4 font-semibold text-gray-700">Status</th>
                                        <th class="py-3 px-4 font-semibold text-gray-700 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($idms as $item)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="py-3 px-4 font-medium">{{ $item->tahun }}</td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center gap-2">
                                                <div class="w-16 h-2 bg-gray-200 rounded-full overflow-hidden">
                                                    <div class="h-full bg-blue-500 rounded-full" style="width: {{ $item->indeks_sosial }}%"></div>
                                                </div>
                                                <span class="text-sm">{{ $item->indeks_sosial }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center gap-2">
                                                <div class="w-16 h-2 bg-gray-200 rounded-full overflow-hidden">
                                                    <div class="h-full bg-green-500 rounded-full" style="width: {{ $item->indeks_ekonomi }}%"></div>
                                                </div>
                                                <span class="text-sm">{{ $item->indeks_ekonomi }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center gap-2">
                                                <div class="w-16 h-2 bg-gray-200 rounded-full overflow-hidden">
                                                    <div class="h-full bg-teal-500 rounded-full" style="width: {{ $item->indeks_ekologi }}%"></div>
                                                </div>
                                                <span class="text-sm">{{ $item->indeks_ekologi }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="font-bold text-emerald-600">{{ number_format($item->nilai_idm, 2) }}</span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold
                                                {{ $item->status_desa == 'Mandiri' ? 'bg-green-100 text-green-800' :
                                                   ($item->status_desa == 'Maju' ? 'bg-blue-100 text-blue-800' :
                                                   ($item->status_desa == 'Berkembang' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) }}">
                                                {{ $item->status_desa ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <!-- ✅ Pass model object, bukan ID -->
                                                <a href="{{ route('admin.idm.edit', $item) }}" class="text-emerald-600 hover:text-emerald-700 font-medium text-sm">
                                                    ✏️ Edit
                                                </a>
                                                <form action="{{ route('admin.idm.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data IDM tahun {{ $item->tahun }}?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-700 font-medium text-sm">
                                                        🗑️ Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="py-8 text-center text-gray-500">
                                            <div class="text-4xl mb-2">📭</div>
                                            <p>Belum ada data IDM</p>
                                            <a href="{{ route('admin.idm.create') }}" class="text-emerald-600 hover:underline mt-2 inline-block">Tambah data pertama</a>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4">
                            {{ $idms->links() }}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
