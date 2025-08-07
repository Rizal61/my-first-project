<x-app-layout>
    <x-slot name="header">
        {{-- Mengubah warna teks header menjadi putih --}}
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Kelola Pegawai') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Tombol Tambah Pegawai dengan gaya Glassmorphism (biru cerah) --}}
            <a href="{{ route('admin.pegawai.create') }}"
               class="mb-4 inline-block px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold rounded-full shadow-lg transform hover:scale-105 transition ease-in-out duration-300">
                + Tambah Pegawai
            </a>

            {{-- Kontainer utama tabel dengan efek Glassmorphism --}}
            <div class="glass-card shadow-xl rounded-lg p-6 mt-6"> {{-- Menambahkan margin-top --}}
                <div class="overflow-x-auto glass-table-wrapper"> {{-- Menggunakan glass-table-wrapper --}}
                    <table class="min-w-full text-sm glass-table"> {{-- Menggunakan glass-table --}}
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-white uppercase">Nama</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-white uppercase">Email</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-white uppercase">Tempat Lahir</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-white uppercase">Tanggal Lahir</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-white uppercase">No. HP (WA)</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-white uppercase">Alamat</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-white uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr class="border-t">
                                    <td class="px-4 py-3">{{ $user->name }}</td>
                                    <td class="px-4 py-3">{{ $user->email }}</td>
                                    <td class="px-4 py-3">{{ $user->tempat_lahir ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $user->tanggal_lahir ? \Carbon\Carbon::parse($user->tanggal_lahir)->format('d-m-Y') : '-' }}</td>
                                    <td class="px-4 py-3">{{ $user->no_hp ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $user->alamat ?? '-' }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        {{-- Tombol Edit dengan gaya Glassmorphism (biru) --}}
                                        <a href="{{ route('admin.pegawai.edit', $user->id) }}" class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-md text-xs font-semibold transition mr-2">Edit</a>
                                        {{-- Tombol Hapus dengan gaya Glassmorphism (merah) --}}
                                        <form method="POST" action="{{ route('admin.pegawai.destroy', $user->id) }}" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin ingin menghapus pegawai ini?')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-xs font-semibold transition">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center px-4 py-3 text-white opacity-80">Tidak ada data pegawai.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
