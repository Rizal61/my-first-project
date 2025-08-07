<x-app-layout>
    <x-slot name="header">
        {{-- Header halaman --}}
        <h2 class="font-semibold text-2xl text-white leading-tight">
            {{ __('Rekap Absensi Anda') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-card shadow-xl rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4 text-white">Filter Absensi Bulanan</h3>

                {{-- Filter Bulan (menggunakan input type="month") --}}
                <form action="{{ route('absensi.rekapPegawai') }}" method="GET" class="mb-6 flex flex-wrap items-end gap-4">
                    <div>
                        <label for="bulan" class="block font-medium text-sm text-white opacity-90 mb-1">Pilih Bulan:</label>
                        {{-- Menggunakan input type="month" dengan class glass-form-input --}}
                        <input type="month" name="bulan" id="bulan" value="{{ $selectedBulan }}"
                               class="glass-form-input w-full">
                    </div>
                    <div class="pt-6">
                        <button type="submit"
                                class="glass-button-show">
                            Tampilkan
                        </button>
                    </div>
                </form>

                {{-- Rekap Tabel --}}
                <div class="mb-8">
                    <h4 class="text-lg font-bold text-white mb-3">
                        {{ \Carbon\Carbon::createFromFormat('Y-m', $selectedBulan)->isoFormat('MMMM YYYY') }}
                    </h4>

                    <div class="overflow-x-auto glass-table-wrapper">
                        <table class="min-w-full divide-y divide-white/10 text-sm glass-table">
                            <thead class="bg-white/10">
                                <tr>
                                    <th class="py-2 px-2 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Tanggal</th>
                                    <th class="py-2 px-2 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Jam Masuk</th>
                                    <th class="py-2 px-2 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Jam Pulang</th>
                                    <th class="py-2 px-2 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                                    <th class="py-2 px-2 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10 text-white">
                                @for ($i = 0; $i < $daysInMonth; $i++)
                                    @php
                                        $tanggal = $tanggalMulai->copy()->addDays($i);
                                        $tanggalStr = $tanggal->format('Y-m-d');
                                        $data = $absensi[$tanggalStr] ?? null;
                                        $isWeekend = $tanggal->isWeekend();
                                        $isFuture = $tanggal->isFuture();
                                        $isToday = $tanggal->isToday();

                                        $statusDisplay = '-';
                                        $keteranganDisplay = '-';

                                        if ($data) {
                                            $statusDisplay = $data->status_display;
                                            $keteranganDisplay = $data->keterangan_display;
                                        } elseif ($isWeekend) {
                                            $statusDisplay = 'Weekend';
                                            $keteranganDisplay = 'Weekend';
                                        } elseif ($isFuture) {
                                            $statusDisplay = '-';
                                            $keteranganDisplay = '-';
                                        } elseif ($isToday && !$data) {
                                            $statusDisplay = '-';
                                            $keteranganDisplay = '-';
                                        } elseif (!$data) {
                                            $statusDisplay = '-';
                                            $keteranganDisplay = 'Tidak Hadir';
                                        }
                                    @endphp
                                    <tr class="{{ $isWeekend ? 'bg-white/5' : '' }}">
                                        <td class="px-4 py-2 whitespace-nowrap text-sm">{{ $tanggal->format('d-m-Y') }}</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm">
                                            {{ $data?->jam_masuk ? \Carbon\Carbon::parse($data->jam_masuk)->format('H:i:s') : '-' }}
                                        </td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm">
                                            {{ $data?->jam_pulang ? \Carbon\Carbon::parse($data->jam_pulang)->format('H:i:s') : '-' }}
                                        </td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm">
                                            <span class="font-semibold
                                                @if($statusDisplay === 'Terlambat') text-red-400
                                                @elseif($statusDisplay === 'Tepat Waktu') text-green-400
                                                @else text-gray-400
                                                @endif">
                                                {{ $statusDisplay }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm">
                                            <span class="font-semibold
                                                @if($keteranganDisplay === 'Hadir') text-green-400
                                                @elseif($keteranganDisplay === 'Izin') text-yellow-400
                                                @elseif($keteranganDisplay === 'Tidak Hadir') text-red-400
                                                @elseif($keteranganDisplay === 'Pending') text-blue-400
                                                @else text-gray-400
                                                @endif">
                                                {{ $keteranganDisplay }}
                                            </span>
                                        </td>
                                    </tr>
                                @endfor

                                @if ($daysInMonth > 0 && $absensi->isEmpty())
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-400">
                                            Tidak ada data absensi untuk bulan ini.
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const bulanInput = document.getElementById('bulan');
            if (bulanInput) {
                // Trik yang lebih agresif: kosongkan nilai, lalu set kembali
                // Ini seringkali memaksa browser untuk mereset dan merender ulang picker
                bulanInput.value = ''; // Kosongkan nilai terlebih dahulu
                setTimeout(() => {
                    bulanInput.value = "{{ $selectedBulan }}"; // Set nilai yang benar setelah jeda singkat
                }, 10); // Jeda sangat singkat (10ms)
            }
        });
    </script>
    @endpush
</x-app-layout>
