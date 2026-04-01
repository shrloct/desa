<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="lg:ml-64 min-h-screen bg-gray-50">

        <!-- Top Bar -->
        <div class="bg-white border-b border-gray-200 px-8 py-4">
            <h2 class="text-2xl font-bold text-gray-800">✏️ Edit Infografis</h2>
        </div>

        <div class="py-8">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

                <!-- Back Button -->
                <div class="mb-6">
                    <a href="{{ route('admin.infografis.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-emerald-600 transition-colors">
                        <span>←</span>
                        <span>Kembali ke Daftar Infografis</span>
                    </a>
                </div>

                <!-- Form Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl">
                    <div class="p-8">
                        <form action="{{ route('admin.infografis.update', $infografis) }}" method="POST" enctype="multipart/form-data">
                            @csrf @method('PUT')

                            <!-- Judul -->
                            <div class="mb-5">
                                <label class="block text-gray-700 font-semibold mb-2">Judul Infografis <span class="text-red-500">*</span></label>
                                <input type="text" name="judul"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500"
                                       value="{{ old('judul', $infografis->judul) }}" required>
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-5">
                                <label class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                                <textarea name="deskripsi" rows="3"
                                          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500">{{ old('deskripsi', $infografis->deskripsi) }}</textarea>
                            </div>

                            <!-- Urutan -->
                            <div class="mb-5">
                                <label class="block text-gray-700 font-semibold mb-2">Urutan Tampil</label>
                                <input type="number" name="urutan"
                                       class="w-24 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500"
                                       value="{{ old('urutan', $infografis->urutan) }}" min="0">
                            </div>

                            <!-- Current Image -->
                            @if($infografis->gambar)
                            <div class="mb-5">
                                <label class="block text-gray-700 font-semibold mb-2">Gambar Saat Ini</label>
                                <img src="{{ asset('storage/' . $infografis->gambar) }}" alt="{{ $infografis->judul }}" class="max-h-48 rounded-lg shadow mb-2">
                                <p class="text-sm text-gray-500">Upload gambar baru untuk mengganti</p>
                            </div>
                            @endif

                            <!-- Upload Gambar Baru -->
                            <div class="mb-6">
                                <label class="block text-gray-700 font-semibold mb-2">Ganti Gambar (Opsional)</label>
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-emerald-400 transition">
                                    <input type="file" name="gambar" accept="image/*" class="hidden" id="gambarInput">
                                    <label for="gambarInput" class="cursor-pointer">
                                        <div class="text-4xl mb-2">🖼️</div>
                                        <p class="text-gray-600 font-medium">Klik untuk upload gambar baru</p>
                                        <p class="text-sm text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti</p>
                                    </label>
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="flex gap-3 pt-6 border-t border-gray-200">
                                <button type="submit" class="bg-emerald-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-all hover:shadow-lg">
                                    ✅ Update Infografis
                                </button>
                                <a href="{{ route('admin.infografis.index') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-300 transition-all">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Script Preview Gambar -->
    <script>
        document.getElementById('gambarInput').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            const preview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('previewImg');
            const fileNameEl = document.getElementById('fileName');

            if (fileName) {
                fileNameEl.textContent = '📁 ' + fileName;
                previewImg.src = URL.createObjectURL(e.target.files[0]);
                preview.classList.remove('hidden');
            }
        });
    </script>
</x-app-layout>
