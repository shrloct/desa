<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="lg:ml-64 min-h-screen bg-gray-50">

        <!-- Top Bar -->
        <div class="bg-white border-b border-gray-200 px-8 py-4">
            <h2 class="text-2xl font-bold text-gray-800">➕ Tambah Berita Baru</h2>
        </div>

        <div class="py-8">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

                <!-- Back Button -->
                <div class="mb-6">
                    <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-emerald-600 transition-colors">
                        <span>←</span>
                        <span>Kembali ke Daftar Berita</span>
                    </a>
                </div>

                <!-- Form Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl">
                    <div class="p-8">
                        <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Judul Berita -->
                            <div class="mb-6">
                                <label class="block text-gray-700 font-semibold mb-2">Judul Berita <span class="text-red-500">*</span></label>
                                <input type="text" name="judul"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
                                       value="{{ old('judul') }}"
                                       required
                                       placeholder="Masukkan judul berita">
                                @error('judul')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Konten Berita -->
                            <div class="mb-6">
                                <label class="block text-gray-700 font-semibold mb-2">Konten <span class="text-red-500">*</span></label>
                                <textarea name="konten"
                                          rows="10"
                                          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
                                          required
                                          placeholder="Tulis konten berita disini...">{{ old('konten') }}</textarea>
                                @error('konten')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Gambar & Tanggal (Grid) -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <!-- Gambar -->
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Gambar</label>
                                    <input type="file" name="gambar"
                                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
                                           accept="image/*">
                                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG • Max: 2MB</p>
                                    @error('gambar')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Tanggal Publikasi -->
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Tanggal Publikasi <span class="text-red-500">*</span></label>
                                    <input type="date" name="tanggal_publikasi"
                                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
                                           value="{{ old('tanggal_publikasi', date('Y-m-d')) }}"
                                           required>
                                    @error('tanggal_publikasi')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="mb-8">
                                <label class="block text-gray-700 font-semibold mb-2">Status <span class="text-red-500">*</span></label>
                                <select name="status"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
                                    <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>🟢 Published</option>
                                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>⚪ Draft</option>
                                </select>
                                @error('status')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Buttons -->
                            <div class="flex gap-3 pt-6 border-t border-gray-200">
                                <button type="submit" class="bg-emerald-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-all hover:shadow-lg">
                                    💾 Simpan Berita
                                </button>
                                <a href="{{ route('admin.berita.index') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-300 transition-all">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
