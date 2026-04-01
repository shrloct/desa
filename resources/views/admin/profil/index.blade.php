<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="lg:ml-64 min-h-screen bg-gray-50">

        <!-- Top Bar -->
        <div class="bg-white border-b border-gray-200 px-8 py-4">
            <h2 class="text-2xl font-bold text-gray-800">🏛️ Kelola Profil Desa</h2>
        </div>

        <div class="py-8">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

                <!-- Success Message -->
                @if(session('success'))
                <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 px-4 py-3 rounded-lg mb-6">
                    ✅ {{ session('success') }}
                </div>
                @endif

                @if($profil)
                <!-- Profil Exists: Show Summary + Edit Button -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl">
                    <div class="p-8">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="text-lg font-medium text-gray-900">Profil Saat Ini</h3>
                            <!-- ✅ Pass model object, bukan ID -->
                            <a href="{{ route('admin.profil.edit', $profil) }}" class="inline-flex items-center bg-emerald-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-emerald-700 transition-all">
                                ✏️ Edit Profil
                            </a>
                        </div>

                        <!-- Info Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm text-gray-500">Nama Desa</p>
                                <p class="font-semibold text-gray-800">{{ $profil->nama_desa }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Kepala Desa</p>
                                <p class="font-semibold text-gray-800">{{ $profil->nama_kepala_desa }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Alamat Kantor</p>
                                <p class="font-semibold text-gray-800">{{ $profil->alamat_kantor }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Kontak</p>
                                <p class="font-semibold text-gray-800">{{ $profil->telepon ?? '-' }} | {{ $profil->email ?? '-' }}</p>
                            </div>
                        </div>

                        <!-- Images Preview -->
                        <div class="mt-6 pt-6 border-t">
                            <p class="text-sm text-gray-500 mb-3">Gambar:</p>
                            <div class="flex gap-4">
                                @if($profil->logo_desa)
                                <div>
                                    <p class="text-xs text-gray-500 mb-1">Logo</p>
                                    <img src="{{ asset('storage/' . $profil->logo_desa) }}" class="w-20 h-20 object-cover rounded-lg border">
                                </div>
                                @endif
                                @if($profil->foto_kantor)
                                <div>
                                    <p class="text-xs text-gray-500 mb-1">Foto Kantor</p>
                                    <img src="{{ asset('storage/' . $profil->foto_kantor) }}" class="w-20 h-20 object-cover rounded-lg border">
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <!-- No Profile: Show Create Button -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl text-center py-12">
                    <div class="text-5xl mb-4">🏛️</div>
                    <p class="text-gray-500 mb-6">Belum ada profil desa</p>
                    <a href="{{ route('admin.profil.create') }}" class="inline-flex items-center bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-all hover:shadow-lg">
                        ➕ Buat Profil Desa Pertama
                    </a>
                </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
