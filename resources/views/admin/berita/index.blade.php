<x-app-layout>
    <x-slot name="header"></x-slot>
    <div class="lg:ml-64 min-h-screen bg-gray-50">

        <!-- Top Bar -->
        <div class="bg-white border-b border-gray-200 px-8 py-1">
            <h2 class="text-2xl font-bold text-gray-800">📰 Kelola Berita</h2>
        </div>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between mb-4">
                <h3 class="text-lg font-medium">Daftar Berita</h3>
                <a href="{{ route('admin.berita.create') }}" class="bg-emerald-600 text-white px-4 py-2 rounded hover:bg-emerald-700">+ Tambah Berita</a>
            </div>

            @if(session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2">Judul</th>
                                <th class="text-left py-2">Tanggal</th>
                                <th class="text-left py-2">Status</th>
                                <th class="text-left py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($beritas as $berita)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2">{{ $berita->judul }}</td>
                                <td class="py-2">{{ $berita->tanggal_publikasi?->format('d M Y') }}</td>
                                <td class="py-2">
                                    <span class="px-2 py-1 rounded text-xs {{ $berita->status == 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $berita->status }}
                                    </span>
                                </td>
                                <td class="py-2 flex gap-2">
                                    <a href="{{ route('admin.berita.edit', $berita) }}" class="text-emerald-600">Edit</a>

                                    <form action="{{ route('admin.berita.destroy', $berita) }}" method="POST" onsubmit="return confirm('Hapus berita ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-gray-500">Belum ada berita</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $beritas->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
