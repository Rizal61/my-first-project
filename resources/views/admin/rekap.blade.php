<x-app-layout>
    {{-- Header halaman --}}
    <x-slot name="header">
        {{-- Mengubah warna teks header menjadi putih --}}
        <h2 class="font-semibold text-2xl text-white leading-tight">
            {{ __('Rekap Absensi Pegawai Bulanan') }}
        </h2>
    </x-slot>

    <div class="py-10"> {{-- Mengubah py-6 menjadi py-10 untuk konsistensi --}}
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            {{-- Kontainer utama dengan efek Glassmorphism --}}
            <div class="glass-card shadow-xl rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4 text-white">Filter Rekap Absensi</h3>

                <form method="GET" class="mb-6 flex flex-wrap items-end gap-4">
                    <div>
                        {{-- Label dan select dengan gaya Glassmorphism --}}
                        <label for="pegawai_id" class="block font-medium text-sm text-white opacity-90 mb-1">Pilih Pegawai:</label>
                        <select name="pegawai_id" id="pegawai_id" class="glass-form-input w-full">
                            <option value="" class="bg-gray-800 text-white">-- Pilih Pegawai --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ $pegawaiId == $user->id ? 'selected' : '' }} class="bg-gray-800 text-white">
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        {{-- Label dan input bulan dengan gaya Glassmorphism --}}
                        <label for="bulan" class="block font-medium text-sm text-white opacity-90 mb-1">Pilih Bulan:</label>
                        <input type="month" name="bulan" id="bulan" value="{{ $bulan }}" class="glass-form-input w-full">
                    </div>
                    <div class="pt-6 flex gap-2">
                        {{-- Tombol Tampilkan dengan gaya Glassmorphism (hijau) --}}
                        <button type="submit" class="glass-button-show">
                            Tampilkan
                        </button>
                        @if ($pegawaiId && $bulan)
                            {{-- Tombol Export Excel dengan gaya Glassmorphism (orange) --}}
                            <a href="{{ route('admin.rekap.bulanan.export', ['pegawai_id' => $pegawaiId, 'bulan' => $bulan]) }}"
                               class="inline-block px-4 py-2 bg-gradient-to-r from-orange-400 to-red-500 hover:from-orange-500 hover:to-red-600 text-white rounded-md shadow-lg transform hover:scale-105 transition ease-in-out duration-300 font-semibold text-sm">
                                Export Excel
                            </a>
                        @endif
                    </div>
                </form>

                {{-- MENGEMBALIKAN FUNGSI ASLI: Hanya tampilkan tabel jika pegawaiId dipilih --}}
                @if ($pegawaiId)
                    {{-- Wrapper untuk tabel dengan overflow dan border-radius --}}
                    <div class="overflow-x-auto glass-table-wrapper">
                        <table class="min-w-full text-sm glass-table">
                            <thead>
                                <tr>
                                    <th class="py-2 px-2 text-left">Tanggal</th>
                                    <th class="py-2 px-2 text-left">Jam Masuk</th>
                                    <th class="py-2 px-2 text-left">Lokasi Masuk</th>
                                    <th class="py-2 px-2 text-left">Jam Pulang</th>
                                    <th class="py-2 px-2 text-left">Lokasi Pulang</th>
                                    <th class="py-2 px-2 text-left">Status</th>
                                    <th class="py-2 px-2 text-left">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for ($i = 0; $i < $daysInMonth; $i++)
                                    @php
                                        $tanggal = $tanggalMulai->copy()->addDays($i);
                                        $tanggalStr = $tanggal->format('Y-m-d');
                                        // PERBAIKAN DI SINI: Menggunakan $absensi seperti kode asli Anda
                                        $data = $absensi[$tanggalStr] ?? null;
                                        $isWeekend = $tanggal->isWeekend();
                                        $isFuture = $tanggal->isFuture();
                                        $isToday = $tanggal->isToday();
                                    @endphp
                                    <tr class="{{ $isWeekend ? 'bg-gray-700 opacity-70' : '' }}"> {{-- Baris weekend sedikit berbeda --}}
                                        <td class="py-1 px-2">{{ $tanggal->format('d-m-Y') }}</td> {{-- Format tanggal --}}
                                        <td class="py-1 px-2 text-center whitespace-nowrap">
                                            {{-- PERBAIKAN: Format jam_masuk agar hanya menampilkan waktu --}}
                                            {{ $data && $data->jam_masuk ? \Carbon\Carbon::parse($data->jam_masuk)->format('H:i:s') : '-' }}
                                        </td>
                                        <td class="py-1 px-2 text-center whitespace-nowrap">
                                            @if ($data && $data->latitude_masuk && $data->longitude_masuk)
                                                <a href="https://www.google.com/maps/search/?api=1&query={{ $data->latitude_masuk }},{{ $data->longitude_masuk }}" target="_blank" class="text-blue-400 hover:underline">
                                                    Lihat Lokasi
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="py-1 px-2 text-center whitespace-nowrap">
                                            {{-- PERBAIKAN: Format jam_pulang agar hanya menampilkan waktu --}}
                                            {{ $data && $data->jam_pulang ? \Carbon\Carbon::parse($data->jam_pulang)->format('H:i:s') : '-' }}
                                        </td>
                                        <td class="py-1 px-2 text-center whitespace-nowrap">
                                            @if ($data && $data->latitude_pulang && $data->longitude_pulang)
                                                <a href="https://www.google.com/maps/search/?api=1&query={{ $data->latitude_pulang }},{{ $data->longitude_pulang }}" target="_blank" class="text-blue-400 hover:underline">
                                                    Lihat Lokasi
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="py-1 px-2 text-center whitespace-nowrap">
                                            @php
                                                $displayStatus = $data?->status_display ?? '-';
                                            @endphp
                                            <span class="
                                                font-semibold
                                                @if($displayStatus === 'Terlambat') text-red-400
                                                @elseif($displayStatus === 'Tepat Waktu') text-green-400
                                                @endif
                                            ">
                                                {{ $displayStatus }}
                                                @if ($displayStatus === 'Terlambat' && $data?->lama_terlambat_display)
                                                    <span class="text-red-400 text-xs opacity-80"> ({{ $data->lama_terlambat_display }})</span>
                                                @endif
                                            </span>
                                        </td>
                                        <td class="py-1 px-2 text-center whitespace-nowrap">
                                            @php
                                                $keterangan = $data?->keterangan_display ?? '-';
                                            @endphp
                                            <span class="font-semibold
                                                @if($keterangan === 'Hadir') text-green-400
                                                @elseif($keterangan === 'Izin') text-yellow-400
                                                @elseif($keterangan === 'Tidak Hadir') text-red-400
                                                @elseif($keterangan === 'Pending') text-blue-400
                                                @endif
                                            ">
                                                {{ $keterangan }}
                                            </span>
                                        </td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                @else
                    {{-- Pesan jika pegawai belum dipilih, sesuai fungsionalitas asli yang tidak menampilkan tabel --}}
                    <p class="text-white opacity-80">Silakan pilih pegawai untuk melihat rekap absensi bulanan.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
