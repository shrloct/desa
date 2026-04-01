<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Berita') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- ✅ PERBAIKAN: Pass $berita (model object), bukan $berita->id -->
                    <form action="{{ route('admin.berita.update', $berita) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Judul Berita</label>
                            <input type="text" name="judul" class="w-full border rounded-lg px-4 py-2" value="{{ old('judul', $berita->judul) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Konten</label>
                            <textarea name="konten" rows="8" class="w-full border rounded-lg px-4 py-2" required>{{ old('konten', $berita->konten) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Gambar</label>
                            @if($berita->gambar)
                            <img src="{{ asset('storage/' . $berita->gambar) }}" class="w-48 h-32 object-cover rounded mb-2">
                            @endif
                            <input type="file" name="gambar" class="w-full border rounded-lg px-4 py-2" accept="image/*">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Tanggal Publikasi</label>
                            <!-- ✅ Pastikan format date untuk input type="date" -->
                            <input type="date" name="tanggal_publikasi" class="w-full border rounded-lg px-4 py-2"
                                   value="{{ old('tanggal_publikasi', $berita->tanggal_publikasi?->format('Y-m-d')) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Status</label>
                            <select name="status" class="w-full border rounded-lg px-4 py-2">
                                <option value="published" {{ old('status', $berita->status) == 'published' ? 'selected' : '' }}>Published</option>
                                <option value="draft" {{ old('status', $berita->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            </select>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded hover:bg-emerald-700">Update</button>
                            <a href="{{ route('admin.berita.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
