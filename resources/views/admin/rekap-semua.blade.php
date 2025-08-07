<x-app-layout>
    {{-- Header halaman --}}
    <x-slot name="header">
        {{-- Mengubah warna teks header menjadi putih --}}
        <h2 class="font-semibold text-2xl text-white leading-tight">
            {{ __('Rekap Absensi Semua Pegawai') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Form Filter Bulan dengan Glassmorphism --}}
            <div class="glass-card p-6 rounded-lg shadow-xl">
                <form method="GET" action="{{ route('admin.rekap.semua') }}" class="flex flex-wrap items-end gap-4">
                    <div class="flex-grow">
                        <label for="bulan" class="block text-white opacity-90 font-medium mb-1">Pilih Bulan:</label>
                        <input type="month" name="bulan" id="bulan"
                            value="{{ $bulan }}"
                            class="glass-form-input w-full">
                    </div>
                    <div class="pt-6 flex gap-2">
                        <button type="submit"
                            class="glass-button-show"> {{-- Menggunakan class glass-button-show (hijau) --}}
                            Tampilkan
                        </button>
                        {{-- Tombol Export Harian ke Excel dengan gaya Glassmorphism (orange) --}}
                        <a href="{{ route('admin.rekap.semua.export.bulanan', ['bulan' => request('bulan', now()->format('Y-m'))]) }}"
                            class="inline-block px-4 py-2 bg-gradient-to-r from-orange-400 to-red-500 hover:from-orange-500 hover:to-red-600 text-white rounded-md shadow-lg transform hover:scale-105 transition ease-in-out duration-300 font-semibold text-sm">
                             Export Rekap Bulanan Semua Pegawai
                        </a>
                    </div>
                </form>
            </div>

            <!-- Tabel Harian per Tanggal (dengan status) -->
            <div class="overflow-x-auto glass-table-wrapper"> {{-- Menggunakan glass-table-wrapper --}}
                <table class="min-w-full text-sm glass-table"> {{-- Menggunakan glass-table --}}
                    <thead>
                        <tr>
                            <th class="px-2 py-2">No</th>
                            <th class="px-2 py-2">Nama</th>
                            @foreach ($tanggalList as $tanggal)
                                <th class="px-2 py-2 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($tanggal)->format('d') }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $i => $user)
                            <tr class="hover:bg-gray-50">
                                <td class="border px-2 py-1">{{ $i + 1 }}</td>
                                <td class="border px-2 py-1 text-left">{{ $user->name }}</td>
                                @foreach ($tanggalList as $tanggal)
                                    @php
                                        // $data sekarang dijamin selalu objek Absensi (asli atau dummy)
                                        $data = $absensi[$user->id][$tanggal] ?? null;

                                        $keterangan = $data ? $data->keterangan_display : '-'; // Fallback jika $data entah mengapa null
                                        $status = $data ? ($data->status_display ?? '-') : '-'; // Fallback jika $data atau status_display null

                                        $warnaKeterangan = match($keterangan) {
                                            'Hadir' => 'text-green-400',
                                            'Izin' => 'text-yellow-400',
                                            'Pending' => 'text-blue-400',
                                            'Tidak Hadir' => 'text-red-400',
                                            'Weekend' => 'text-gray-400', // Warna abu-abu untuk weekend
                                            default => 'text-gray-400' // Untuk '-' atau lainnya
                                        };
                                        $warnaStatus = match($status) {
                                            'Tepat Waktu' => 'text-green-400',
                                            'Terlambat' => 'text-red-400',
                                            default => 'text-gray-400' // Untuk null atau '-'
                                        };
                                    @endphp
                                    <td class="border px-2 py-1 leading-tight">
                                        <div class="font-semibold text-xs {{ $warnaKeterangan }}">{{ $keterangan }}</div>
                                        <div class="text-[10px] {{ $warnaStatus }}">{{ $status }}</div>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
