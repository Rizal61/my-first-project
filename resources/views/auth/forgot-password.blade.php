<x-guest-layout>
    {{-- Tag <style> telah dihapus dari sini --}}

    {{-- Kontainer Glassmorphism membungkus seluruh konten forgot password --}}
    <div class="glass-container w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-white mb-2">Lupa Kata Sandi?</h2>
            <p class="text-white opacity-70">Sistem Absensi DPMPTSP Kab. Kediri</p>
        </div>

        <div class="mb-4 text-sm text-white opacity-80">
            {{ __('Lupa kata sandi Anda? Tidak masalah. Cukup beritahu kami alamat email Anda dan kami akan mengirimkan tautan reset kata sandi melalui email yang memungkinkan Anda memilih yang baru.') }}
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 text-white" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" value="{{ __('Email') }}" class="text-white opacity-80" />
                <x-text-input id="email" class="block mt-1 w-full glass-input" type="email" name="email" :value="old('email')" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-primary-button>
                    {{ __('Kirim Tautan Reset Kata Sandi') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
