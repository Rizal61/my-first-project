<x-app-layout>
    <x-slot name="header">
        {{-- Mengubah warna teks header menjadi putih --}}
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Edit Pegawai') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            {{-- Kontainer form dengan efek Glassmorphism --}}
            <form action="{{ route('admin.pegawai.update', $user->id) }}" method="POST" class="glass-card p-6 rounded-lg shadow-xl">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    {{-- Label dengan warna putih --}}
                    <label class="block text-white opacity-90 font-medium mb-2">Nama</label>
                    {{-- Input dengan gaya Glassmorphism --}}
                    <input type="text" name="name" value="{{ $user->name }}" class="glass-input w-full" required>
                </div>

                <div class="mb-4">
                    {{-- Label dengan warna putih --}}
                    <label class="block text-white opacity-90 font-medium mb-2">Email</label>
                    {{-- Input dengan gaya Glassmorphism --}}
                    <input type="email" name="email" value="{{ $user->email }}" class="glass-input w-full" required>
                </div>

                <div class="mb-4">
                    {{-- Label dengan warna putih --}}
                    <label class="block text-white opacity-90 font-medium mb-2">Tempat Lahir</label>
                    {{-- Input dengan gaya Glassmorphism --}}
                    <input type="text" name="tempat_lahir" value="{{ $user->tempat_lahir }}" class="glass-input w-full">
                </div>

                <div class="mb-4">
                    {{-- Label dengan warna putih --}}
                    <label class="block text-white opacity-90 font-medium mb-2">Tanggal Lahir</label>
                    {{-- Input dengan gaya Glassmorphism --}}
                    <input type="date" name="tanggal_lahir" value="{{ $user->tanggal_lahir }}" class="glass-input w-full">
                </div>

                <div class="mb-4">
                    {{-- Label dengan warna putih --}}
                    <label class="block text-white opacity-90 font-medium mb-2">No HP (WA)</label>
                    {{-- Input dengan gaya Glassmorphism --}}
                    <input type="text" name="no_hp" value="{{ $user->no_hp }}" class="glass-input w-full">
                </div>

                <div class="mb-4">
                    {{-- Label dengan warna putih --}}
                    <label class="block text-white opacity-90 font-medium mb-2">Alamat</label>
                    {{-- Textarea dengan gaya Glassmorphism --}}
                    <textarea name="alamat" rows="3" class="glass-input w-full">{{ $user->alamat }}</textarea>
                </div>

                <div class="mb-4">
                    {{-- Label dengan warna putih --}}
                    <label class="block text-white opacity-90 font-medium mb-2">Password Baru (opsional)</label>
                    {{-- Input dengan gaya Glassmorphism --}}
                    <input type="password" name="password" class="glass-input w-full">
                </div>

                {{-- Tombol Update dengan gaya Glassmorphism (biru cerah) --}}
                <button type="submit"
                        class="inline-block px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold rounded-full shadow-lg transform hover:scale-105 transition ease-in-out duration-300">
                    Update
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
