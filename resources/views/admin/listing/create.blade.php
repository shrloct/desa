<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="lg:ml-64 min-h-screen bg-gray-50">

        <!-- Top Bar -->
        <div class="bg-white border-b border-gray-200 px-8 py-4">
            <h2 class="text-2xl font-bold text-gray-800">➕ Tambah Data Listing</h2>
        </div>

        <div class="py-8">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

                <!-- Back Button -->
                <div class="mb-6">
                    <a href="{{ route('admin.listing.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-emerald-600 transition-colors">
                        <span>←</span>
                        <span>Kembali ke Daftar Listing</span>
                    </a>
                </div>

                <!-- Form Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl">
                    <div class="p-8">
                        <form action="{{ route('admin.listing.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Kategori -->
                            <div class="mb-5">
                                <label class="block text-gray-700 font-semibold mb-2">Kategori <span class="text-red-500">*</span></label>
                                <select name="kategori" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="Penduduk" {{ old('kategori') == 'Penduduk' ? 'selected' : '' }}>👥 Penduduk</option>
                                    <option value="Potensi" {{ old('kategori') == 'Potensi' ? 'selected' : '' }}>💡 Potensi Desa</option>
                                    <option value="APBDes" {{ old('kategori') == 'APBDes' ? 'selected' : '' }}>📊 APBDes</option>
                                    <option value="Struktur" {{ old('kategori') == 'Struktur' ? 'selected' : '' }}>🏛️ Struktur Organisasi</option>
                                    <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>📁 Lainnya</option>
                                </select>
                                @error('kategori')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Judul -->
                            <div class="mb-5">
                                <label class="block text-gray-700 font-semibold mb-2">Judul Data <span class="text-red-500">*</span></label>
                                <input type="text" name="judul" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" value="{{ old('judul') }}" required placeholder="Contoh: Jumlah Penduduk per Dusun">
                                @error('judul')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-5">
                                <label class="block text-gray-700 font-semibold mb-2">Deskripsi <span class="text-red-500">*</span></label>
                                <textarea name="deskripsi" rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required placeholder="Jelaskan data ini secara lengkap">{{ old('deskripsi') }}</textarea>
                                @error('deskripsi')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- File Lampiran -->
                            <div class="mb-6">
                                <label class="block text-gray-700 font-semibold mb-2">File Lampiran (Opsional)</label>
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-emerald-400 transition">
                                    <input type="file" name="file_lampiran" accept=".pdf,.doc,.docx,.xls,.xlsx" class="hidden" id="fileInput">
                                    <label for="fileInput" class="cursor-pointer">
                                        <div class="text-4xl mb-2">📎</div>
                                        <p class="text-gray-600 font-medium">Klik untuk upload file</p>
                                        <p class="text-sm text-gray-500 mt-1">Format: PDF, DOC, XLS • Max: 5MB</p>
                                    </label>
                                    <p id="fileName" class="text-sm text-emerald-600 mt-2 font-medium"></p>
                                </div>
                                @error('file_lampiran')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Buttons -->
                            <div class="flex gap-3 pt-6 border-t border-gray-200">
                                <button type="submit" class="bg-emerald-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-all hover:shadow-lg">
                                    💾 Simpan Data
                                </button>
                                <a href="{{ route('admin.listing.index') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-300 transition-all">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.getElementById('fileInput').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            document.getElementById('fileName').textContent = fileName ? '📁 ' + fileName : '';
        });
    </script>
</x-app-layout>
