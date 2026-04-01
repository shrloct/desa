<x-guest-layout>
    <!-- Icon & Title -->
    <div class="text-center mb-6">
        <div class="text-5xl mb-3">🔑</div>
        <h2 class="text-2xl font-bold text-gray-800">Lupa Password?</h2>
        <p class="text-sm text-gray-500 mt-2">
            Masukkan email Anda dan kami akan mengirimkan link reset password
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <div class="relative mt-2">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-lg">📧</span>
                <x-text-input id="email" class="block w-full pl-12" type="email" name="email" :value="old('email')" required autofocus placeholder="email@contoh.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Submit Button -->
        <div class="mt-8">
            <button type="submit" class="w-full bg-gradient-to-r from-emerald-600 to-green-600 text-white font-semibold py-3.5 px-6 rounded-xl shadow-lg shadow-emerald-200 hover:shadow-xl hover:shadow-emerald-300 hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
                <span>✉</span>
                <span>{{ __('Email Password Reset Link') }}</span>
            </button>
        </div>
    </form>

    <!-- Back to Login -->
    <div class="mt-6 text-center">
        <a href="{{ route('login') }}" class="text-sm text-emerald-600 hover:text-emerald-700 font-semibold transition-colors inline-flex items-center gap-1">
            <span>←</span> Kembali ke Login
        </a>
    </div>
</x-guest-layout>
