<x-app-layout>
    {{-- Tag <style> telah dihapus dari sini --}}

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Absensi Hari Ini') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Mengganti bg-white dengan glass-card --}}
            <div class="glass-card shadow-xl rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4 text-white">Data Absensi Tanggal {{ \Carbon\Carbon::parse($tanggal)->format('d-m-Y') }}</h3>

                <form method="GET" class="flex flex-wrap items-end gap-4 mb-6">
                    <div>
                        <label for="tanggal" class="block text-sm font-medium text-white opacity-90 mb-1">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal"
                            value="{{ request('tanggal', $tanggal) }}"
                            class="glass-form-input w-full">
                    </div>

                    <div>
                        <label for="user_id" class="block text-sm font-medium text-white opacity-90 mb-1">Pegawai</label>
                        <select name="user_id" id="user_id" class="glass-form-input w-full">
                            <option value="" class="bg-gray-800 text-white">-- Semua Pegawai --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }} class="bg-gray-800 text-white">
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="pt-6">
                        <button type="submit" class="glass-button-show">
                            Tampilkan
                        </button>
                    </div>
                </form>

                @if($absensiHariIni->isEmpty())
                    <p class="text-white opacity-80">Belum ada yang absen untuk filter ini.</p>
                @else
                    <div class="overflow-x-auto glass-table-wrapper"> {{-- Wrapper untuk overflow dan border-radius --}}
                        <table class="min-w-full text-sm glass-table">
                            <thead>
                                <tr>
                                    <th class="py-2 px-2 text-left">Nama</th>
                                    <th class="py-2 px-2 text-left">Jam Masuk</th>
                                    <th class="py-2 px-2 text-left">Lokasi Masuk</th>
                                    <th class="py-2 px-2 text-left">Jam Pulang</th>
                                    <th class="py-2 px-2 text-left">Lokasi Pulang</th>
                                    <th class="py-2 px-2 text-left">Status</th>
                                    <th class="py-2 px-2 text-left">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($absensiHariIni as $absen)
                                    <tr>
                                        <td class="py-1 px-2">{{ $absen->user->name }}</td>
                                        {{-- PERBAIKAN: Format jam_masuk agar hanya menampilkan waktu --}}
                                        <td class="py-1 px-2">{{ $absen->jam_masuk ? \Carbon\Carbon::parse($absen->jam_masuk)->format('H:i:s') : '-' }}</td>
                                        <td class="py-1 px-2">
                                            @if($absen->latitude_masuk && $absen->longitude_masuk)
                                                <a href="https://www.google.com/maps/search/?api=1&query={{ $absen->latitude_masuk }},{{ $absen->longitude_masuk }}" target="_blank">
                                                    Lihat Lokasi
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        {{-- PERBAIKAN: Format jam_pulang agar hanya menampilkan waktu --}}
                                        <td class="py-1 px-2">{{ $absen->jam_pulang ? \Carbon\Carbon::parse($absen->jam_pulang)->format('H:i:s') : '-' }}</td>
                                        <td class="py-1 px-2">
                                            @if($absen->latitude_pulang && $absen->longitude_pulang)
                                                <a href="https://www.google.com/maps/search/?api=1&query={{ $absen->latitude_pulang }},{{ $absen->longitude_pulang }}" target="_blank">
                                                    Lihat Lokasi
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>

                                        {{-- Status Tepat Waktu / Terlambat --}}
                                        <td class="py-1 px-2">
                                            @php $status = $absen->status_display; @endphp
                                            @if ($status === 'Terlambat')
                                                <span class="text-red-400 font-semibold">{{ $status }}</span>
                                                {{-- Tampilkan lama terlambat jika statusnya Terlambat dan ada data --}}
                                                @if ($absen->lama_terlambat_display)
                                                    <span class="text-red-400 text-xs opacity-80"> ({{ $absen->lama_terlambat_display }})</span>
                                                @endif
                                            @elseif ($status === 'Tepat Waktu')
                                                <span class="text-green-400 font-semibold">{{ $status }}</span>
                                            @else
                                                <span class="text-gray-300">-</span>
                                            @endif
                                        </td>

                                        {{-- Keterangan Hadir / Izin / Pending / Tidak Hadir --}}
                                        <td class="py-1 px-2">
                                            @php $keterangan = $absen->keterangan_display; @endphp
                                            @switch($keterangan)
                                                @case('Izin')
                                                    <span class="text-yellow-400 font-semibold">Izin</span>
                                                    @break
                                                @case('Hadir')
                                                    <span class="text-green-400 font-semibold">Hadir</span>
                                                    @break
                                                @case('Pending')
                                                    <span class="text-blue-400 font-semibold">Pending</span>
                                                    @break
                                                @case('Tidak Hadir')
                                                    <span class="text-red-400 font-semibold">Tidak Hadir</span>
                                                    @break
                                                @default
                                                    <span class="text-gray-300">-</span>
                                            @endswitch
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
