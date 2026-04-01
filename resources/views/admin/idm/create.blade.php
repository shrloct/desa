<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="lg:ml-64 min-h-screen bg-gray-50">

        <!-- Top Bar -->
        <div class="bg-white border-b border-gray-200 px-8 py-4">
            <h2 class="text-2xl font-bold text-gray-800">➕ Tambah Data IDM</h2>
        </div>

        <div class="py-8">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

                <!-- Back Button -->
                <div class="mb-6">
                    <a href="{{ route('admin.idm.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-emerald-600 transition-colors">
                        <span>←</span>
                        <span>Kembali ke Daftar IDM</span>
                    </a>
                </div>

                <!-- Form Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl">
                    <div class="p-8">
                        <form action="{{ route('admin.idm.store') }}" method="POST">
                            @csrf

                            <!-- Tahun -->
                            <div class="mb-6">
                                <label class="block text-gray-700 font-semibold mb-2">Tahun <span class="text-red-500">*</span></label>
                                <input type="number" name="tahun"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
                                       value="{{ old('tahun', date('Y')) }}"
                                       required min="2000" max="2100"
                                       placeholder="Contoh: 2024">
                                @error('tahun')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Three Index Cards -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                                <!-- Indeks Sosial -->
                                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                    <label class="block text-blue-800 font-semibold mb-2">👥 Indeks Sosial</label>
                                    <input type="number" step="0.01" name="indeks_sosial"
                                           class="w-full border border-blue-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                           value="{{ old('indeks_sosial') }}"
                                           required min="0" max="100"
                                           placeholder="0 - 100">
                                    @error('indeks_sosial')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                    <p class="text-xs text-blue-600 mt-1">Ketahanan sosial</p>
                                </div>

                                <!-- Indeks Ekonomi -->
                                <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                                    <label class="block text-green-800 font-semibold mb-2">💰 Indeks Ekonomi</label>
                                    <input type="number" step="0.01" name="indeks_ekonomi"
                                           class="w-full border border-green-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                                           value="{{ old('indeks_ekonomi') }}"
                                           required min="0" max="100"
                                           placeholder="0 - 100">
                                    @error('indeks_ekonomi')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                    <p class="text-xs text-green-600 mt-1">Ketahanan ekonomi</p>
                                </div>

                                <!-- Indeks Ekologi -->
                                <div class="bg-teal-50 p-4 rounded-lg border border-teal-200">
                                    <label class="block text-teal-800 font-semibold mb-2">🌿 Indeks Ekologi</label>
                                    <input type="number" step="0.01" name="indeks_ekologi"
                                           class="w-full border border-teal-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition"
                                           value="{{ old('indeks_ekologi') }}"
                                           required min="0" max="100"
                                           placeholder="0 - 100">
                                    @error('indeks_ekologi')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                    <p class="text-xs text-teal-600 mt-1">Ketahanan lingkungan</p>
                                </div>
                            </div>

                            <!-- Info Box -->
                            <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-lg mb-6">
                                <p class="text-emerald-800 font-medium">💡 Nilai IDM akan dihitung otomatis</p>
                                <p class="text-sm text-emerald-700 mt-1">
                                    Rumus: (Sosial + Ekonomi + Ekologi) ÷ 3<br>
                                    Status: ≥80 = Mandiri, ≥60 = Maju, ≥40 = Berkembang, <40 = Tertinggal
                                </p>
                            </div>

                            <!-- Buttons -->
                            <div class="flex gap-3 pt-6 border-t border-gray-200">
                                <button type="submit" class="bg-emerald-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-all hover:shadow-lg">
                                    💾 Simpan Data
                                </button>
                                <a href="{{ route('admin.idm.index') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-300 transition-all">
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
