<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
            <span>➕</span> {{ __('Tambah Profil Desa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl">
                <div class="p-6">
                    <form action="{{ route('admin.profil.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Basic Info -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Nama Desa <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_desa" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500" value="{{ old('nama_desa') }}" required>
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Nama Kepala Desa <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_kepala_desa" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500" value="{{ old('nama_kepala_desa') }}" required>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="block text-gray-700 font-semibold mb-2">NIP Kepala Desa</label>
                            <input type="text" name="nip_kepala_desa" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500" value="{{ old('nip_kepala_desa') }}" placeholder="Opsional">
                        </div>

                        <div class="mb-5">
                            <label class="block text-gray-700 font-semibold mb-2">Alamat Kantor <span class="text-red-500">*</span></label>
                            <textarea name="alamat_kantor" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500" required>{{ old('alamat_kantor') }}</textarea>
                        </div>

                        <!-- Visi Misi -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Visi <span class="text-red-500">*</span></label>
                                <textarea name="visi" rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500" required>{{ old('visi') }}</textarea>
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Misi <span class="text-red-500">*</span></label>
                                <textarea name="misi" rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500" required>{{ old('misi') }}</textarea>
                            </div>
                        </div>

                        <!-- Contact -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Telepon</label>
                                <input type="text" name="telepon" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500" value="{{ old('telepon') }}" placeholder="Contoh: 021-1234567">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Email</label>
                                <input type="email" name="email" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500" value="{{ old('email') }}" placeholder="Contoh: info@desa.id">
                            </div>
                        </div>

                        <!-- Images Upload -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                            <!-- Logo -->
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Logo Desa</label>
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center">
                                    <input type="file" name="logo_desa" accept="image/*" class="hidden" id="logoInput">
                                    <label for="logoInput" class="cursor-pointer">
                                        <span class="text-3xl">🎨</span>
                                        <p class="text-sm text-gray-600 mt-1">Upload Logo</p>
                                    </label>
                                </div>
                            </div>
                            <!-- Foto Kantor -->
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Foto Kantor</label>
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center">
                                    <input type="file" name="foto_kantor" accept="image/*" class="hidden" id="fotoInput">
                                    <label for="fotoInput" class="cursor-pointer">
                                        <span class="text-3xl">🏢</span>
                                        <p class="text-sm text-gray-600 mt-1">Upload Foto</p>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-3">
                            <button type="submit" class="bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-all hover:shadow-lg">
                                💾 Simpan Profil
                            </button>
                            <a href="{{ route('admin.profil.index') }}" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-300 transition-all">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
