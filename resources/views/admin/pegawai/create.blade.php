<x-app-layout>
    <x-slot name="header">
        {{-- Mengubah warna teks header menjadi putih --}}
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Tambah Pegawai') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            {{-- Kontainer form dengan efek Glassmorphism --}}
            <form action="{{ route('admin.pegawai.store') }}" method="POST" class="glass-card p-6 rounded-lg shadow-xl">
                @csrf

                <div class="mb-4">
                    {{-- Label dengan warna putih --}}
                    <label class="block text-white opacity-90 font-medium mb-2">Nama</label>
                    {{-- Input dengan gaya Glassmorphism --}}
                    <input type="text" name="name" class="glass-input w-full" required>
                </div>

                <div class="mb-4">
                    {{-- Label dengan warna putih --}}
                    <label class="block text-white opacity-90 font-medium mb-2">Email</label>
                    {{-- Input dengan gaya Glassmorphism --}}
                    <input type="email" name="email" class="glass-input w-full" required>
                </div>

                <div class="mb-4">
                    {{-- Label dengan warna putih --}}
                    <label class="block text-white opacity-90 font-medium mb-2">Password</label>
                    {{-- Input dengan gaya Glassmorphism --}}
                    <input type="password" name="password" class="glass-input w-full" required>
                </div>

                {{-- Tombol Simpan dengan gaya Glassmorphism (hijau) --}}
                <button type="submit"
                        class="glass-button-show"> {{-- Menggunakan class glass-button-show (hijau) --}}
                    Simpan
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
