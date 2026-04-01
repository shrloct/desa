<nav x-data="{ open: false }" class="fixed top-0 left-0 h-full w-64 bg-white border-r border-gray-200 shadow-lg z-50 transition-transform duration-300 transform"
     :class="open ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

    <!-- Logo Section -->
    <div class="h-20 flex items-center justify-between px-6 border-b border-gray-100">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl flex items-center justify-center text-white text-2xl shadow-lg">
                🏛️
            </div>
            <div>
                <h1 class="text-gray-800 font-bold text-lg leading-tight">Admin Panel</h1>
                <p class="text-gray-500 text-xs">Desa Malasari</p>
            </div>
        </a>

        <!-- Close Button (Mobile) -->
        <button @click="open = false" class="lg:hidden text-gray-500 hover:text-emerald-600 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Menu Items -->
    <div class="py-6 px-4 space-y-2 overflow-y-auto h-[calc(100vh-200px)]">

        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('admin.dashboard')
                     ? 'bg-gradient-to-r from-emerald-500 to-green-600 text-white shadow-lg shadow-emerald-200'
                     : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-600' }}">
            <span class="text-xl">{{ request()->routeIs('admin.dashboard') ? '🎛️' : '🎛️' }}</span>
            <span class="font-medium">Dashboard</span>
            @if(request()->routeIs('admin.dashboard'))
            <span class="ml-auto w-2 h-2 bg-white rounded-full"></span>
            @endif
        </a>

        <!-- Berita -->
        <a href="{{ route('admin.berita.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('admin.berita.*')
                     ? 'bg-gradient-to-r from-emerald-500 to-green-600 text-white shadow-lg shadow-emerald-200'
                     : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-600' }}">
            <span class="text-xl">📰</span>
            <span class="font-medium">Berita</span>
            @if(request()->routeIs('admin.berita.*'))
            <span class="ml-auto w-2 h-2 bg-white rounded-full"></span>
            @endif
        </a>

        <!-- IDM -->
        <a href="{{ route('admin.idm.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('admin.idm.*')
                     ? 'bg-gradient-to-r from-emerald-500 to-green-600 text-white shadow-lg shadow-emerald-200'
                     : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-600' }}">
            <span class="text-xl">📊</span>
            <span class="font-medium">IDM</span>
            @if(request()->routeIs('admin.idm.*'))
            <span class="ml-auto w-2 h-2 bg-white rounded-full"></span>
            @endif
        </a>

        <!-- Infografis -->
        <a href="{{ route('admin.infografis.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('admin.infografis.*')
                     ? 'bg-gradient-to-r from-emerald-500 to-green-600 text-white shadow-lg shadow-emerald-200'
                     : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-600' }}">
            <span class="text-xl">📈</span>
            <span class="font-medium">Infografis</span>
            @if(request()->routeIs('admin.infografis.*'))
            <span class="ml-auto w-2 h-2 bg-white rounded-full"></span>
            @endif
        </a>

        <!-- Listing -->
        <a href="{{ route('admin.listing.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('admin.listing.*')
                     ? 'bg-gradient-to-r from-emerald-500 to-green-600 text-white shadow-lg shadow-emerald-200'
                     : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-600' }}">
            <span class="text-xl">📋</span>
            <span class="font-medium">Listing</span>
            @if(request()->routeIs('admin.listing.*'))
            <span class="ml-auto w-2 h-2 bg-white rounded-full"></span>
            @endif
        </a>

        <!-- Profil -->
        <a href="{{ route('admin.profil.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('admin.profil.*')
                     ? 'bg-gradient-to-r from-emerald-500 to-green-600 text-white shadow-lg shadow-emerald-200'
                     : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-600' }}">
            <span class="text-xl">🏛️</span>
            <span class="font-medium">Profil</span>
            @if(request()->routeIs('admin.profil.*'))
            <span class="ml-auto w-2 h-2 bg-white rounded-full"></span>
            @endif
        </a>

        <!-- Divider -->
        <div class="my-4 border-t border-gray-100"></div>

        <!-- Link ke Website -->
        <a href="/" target="_blank"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-emerald-50 hover:text-emerald-600 transition-all duration-200">
            <span class="text-xl">🌐</span>
            <span class="font-medium">Lihat Website</span>
            <span class="ml-auto text-xs opacity-50">↗</span>
        </a>
    </div>

    <!-- User Profile Section (Bottom) -->
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-100 bg-white">
        <div class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gray-50 mb-2">
            <div class="w-10 h-10 bg-gradient-to-br from-emerald-400 to-green-500 rounded-full flex items-center justify-center text-white font-bold">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-gray-800 text-sm truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 transition-all duration-200">
                <span class="text-xl">🚪</span>
                <span class="font-medium">Logout</span>
            </button>
        </form>
    </div>
</nav>

<!-- Mobile Toggle Button -->
<button @click="open = true"
        class="lg:hidden fixed top-4 left-4 z-50 w-10 h-10 bg-white rounded-lg shadow-md flex items-center justify-center text-gray-600 hover:text-emerald-600 hover:shadow-lg transition">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
    </svg>
</button>

<!-- Overlay (Mobile) -->
<div x-show="open"
     @click="open = false"
     x-transition:enter="transition-opacity duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 bg-black/50 z-40 lg:hidden">
</div>
