<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="lg:ml-64 min-h-screen bg-gray-50">

        <!-- Top Bar -->
        <div class="bg-white border-b border-gray-200 px-8 py-4">
            <h2 class="text-2xl font-bold text-gray-800">✏️ Edit Data Listing</h2>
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
                        <form action="{{ route('admin.listing.update', $listing) }}" method="POST" enctype="multipart/form-data">
                            @csrf @method('PUT')

                            <!-- Kategori -->
                            <div class="mb-5">
                                <label class="block text-gray-700 font-semibold mb-2">Kategori <span class="text-red-500">*</span></label>
                                <select name="kategori" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach(['Penduduk', 'Potensi', 'APBDes', 'Struktur', 'Lainnya'] as $cat)
                                    <option value="{{ $cat }}" {{ old('kategori', $listing->kategori) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Judul -->
                            <div class="mb-5">
                                <label class="block text-gray-700 font-semibold mb-2">Judul Data <span class="text-red-500">*</span></label>
                                <input type="text" name="judul" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500" value="{{ old('judul', $listing->judul) }}" required>
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-5">
                                <label class="block text-gray-700 font-semibold mb-2">Deskripsi <span class="text-red-500">*</span></label>
                                <textarea name="deskripsi" rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500" required>{{ old('deskripsi', $listing->deskripsi) }}</textarea>
                            </div>

                            <!-- Current File -->
                            @if($listing->file_lampiran)
                            <div class="mb-5 p-4 bg-gray-50 rounded-lg">
                                <p class="text-sm text-gray-600 mb-2">File Saat Ini:</p>
                                <a href="{{ asset('storage/' . $listing->file_lampiran) }}" target="_blank" class="text-emerald-600 hover:underline flex items-center gap-2">
                                    📎 {{ basename($listing->file_lampiran) }}
                                </a>
                                <p class="text-xs text-gray-500 mt-2">Upload file baru untuk mengganti</p>
                            </div>
                            @endif

                            <!-- Upload New File -->
                            <div class="mb-6">
                                <label class="block text-gray-700 font-semibold mb-2">Ganti File Lampiran (Opsional)</label>
                                <input type="file" name="file_lampiran" accept=".pdf,.doc,.docx,.xls,.xlsx" class="w-full border border-gray-300 rounded-lg px-4 py-3">
                            </div>

                            <!-- Buttons -->
                            <div class="flex gap-3 pt-6 border-t border-gray-200">
                                <button type="submit" class="bg-emerald-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-all hover:shadow-lg">
                                    ✅ Update Data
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
</x-app-layout>
