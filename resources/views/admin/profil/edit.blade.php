<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="lg:ml-64 min-h-screen bg-gray-50">

        <!-- Top Bar -->
        <div class="bg-white border-b border-gray-200 px-8 py-4">
            <h2 class="text-2xl font-bold text-gray-800">✏️ Edit Profil Desa</h2>
        </div>

        <div class="py-8">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

                <!-- Back Button -->
                <div class="mb-6">
                    <a href="{{ route('admin.profil.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-emerald-600 transition-colors">
                        <span>←</span>
                        <span>Kembali ke Daftar Profil</span>
                    </a>
                </div>

                <!-- Form Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl">
                    <div class="p-8">
                        <form action="{{ route('admin.profil.update', $profil) }}" method="POST" enctype="multipart/form-data">
                            @csrf @method('PUT')

                            <!-- Basic Info -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Nama Desa <span class="text-red-500">*</span></label>
                                    <input type="text" name="nama_desa" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" value="{{ old('nama_desa', $profil->nama_desa) }}" required>
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Nama Kepala Desa <span class="text-red-500">*</span></label>
                                    <input type="text" name="nama_kepala_desa" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" value="{{ old('nama_kepala_desa', $profil->nama_kepala_desa) }}" required>
                                </div>
                            </div>

                            <div class="mb-5">
                                <label class="block text-gray-700 font-semibold mb-2">NIP Kepala Desa</label>
                                <input type="text" name="nip_kepala_desa" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" value="{{ old('nip_kepala_desa', $profil->nip_kepala_desa) }}">
                            </div>

                            <div class="mb-5">
                                <label class="block text-gray-700 font-semibold mb-2">Alamat Kantor <span class="text-red-500">*</span></label>
                                <textarea name="alamat_kantor" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required>{{ old('alamat_kantor', $profil->alamat_kantor) }}</textarea>
                            </div>

                            <!-- Visi Misi -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Visi <span class="text-red-500">*</span></label>
                                    <textarea name="visi" rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required>{{ old('visi', $profil->visi) }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Misi <span class="text-red-500">*</span></label>
                                    <textarea name="misi" rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required>{{ old('misi', $profil->misi) }}</textarea>
                                </div>
                            </div>

                            <!-- Contact -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Telepon</label>
                                    <input type="text" name="telepon" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" value="{{ old('telepon', $profil->telepon) }}">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Email</label>
                                    <input type="email" name="email" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" value="{{ old('email', $profil->email) }}">
                                </div>
                            </div>

                            <!-- Current Images -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                                @if($profil->logo_desa)
                                <div class="p-4 bg-gray-50 rounded-lg">
                                    <p class="text-sm text-gray-600 mb-2">Logo Saat Ini:</p>
                                    <img src="{{ asset('storage/' . $profil->logo_desa) }}" class="w-16 h-16 object-cover rounded mb-2">
                                    <p class="text-xs text-gray-500">Upload baru untuk mengganti</p>
                                </div>
                                @endif
                                @if($profil->foto_kantor)
                                <div class="p-4 bg-gray-50 rounded-lg">
                                    <p class="text-sm text-gray-600 mb-2">Foto Kantor Saat Ini:</p>
                                    <img src="{{ asset('storage/' . $profil->foto_kantor) }}" class="w-16 h-16 object-cover rounded mb-2">
                                    <p class="text-xs text-gray-500">Upload baru untuk mengganti</p>
                                </div>
                                @endif
                            </div>

                            <!-- Upload New Images -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Ganti Logo (Opsional)</label>
                                    <input type="file" name="logo_desa" accept="image/*" class="w-full border border-gray-300 rounded-lg px-4 py-3">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Ganti Foto Kantor (Opsional)</label>
                                    <input type="file" name="foto_kantor" accept="image/*" class="w-full border border-gray-300 rounded-lg px-4 py-3">
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="flex gap-3 pt-6 border-t border-gray-200">
                                <button type="submit" class="bg-emerald-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-all hover:shadow-lg">
                                    ✅ Update Profil
                                </button>
                                <a href="{{ route('admin.profil.index') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-300 transition-all">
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
