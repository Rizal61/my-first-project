<x-app-layout>
    <x-slot name="header">
        {{-- Mengubah warna teks header menjadi putih --}}
        <h2 class="font-semibold text-2xl text-white leading-tight">
            {{ __('Pengajuan Izin') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                {{-- Pesan sukses dengan gaya Glassmorphism --}}
                <div class="glass-card bg-green-500/20 text-green-200 px-4 py-3 rounded-lg mb-4 border border-green-500/30 shadow-md">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                {{-- Pesan error dengan gaya Glassmorphism --}}
                <div class="glass-card bg-red-500/20 text-red-200 px-4 py-3 rounded-lg mb-4 border border-red-500/30 shadow-md">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Kartu Ajukan Izin Baru dengan Glassmorphism --}}
            <div class="glass-card p-6 rounded-lg shadow-md">
                <h3 class="text-xl font-semibold text-white mb-4">Ajukan Izin Baru</h3>
                {{-- Tambahkan enctype="multipart/form-data" jika ada file attachment --}}
                <form action="{{ route('izin.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label for="start_date" class="block text-white opacity-90 text-sm font-bold mb-2">Tanggal Mulai Izin:</label>
                        <input type="date" name="start_date" id="start_date"
                               class="glass-input w-full"
                               required value="{{ old('start_date') }}">
                        @error('start_date')
                            <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="jenis_izin" class="block text-white opacity-90 text-sm font-bold mb-2">Jenis Izin:</label>
                        <select name="jenis_izin" id="jenis_izin"
                                class="glass-input w-full"
                                required>
                            <option value="" class="bg-gray-800 text-white">-- Pilih Jenis Izin --</option>
                            <option value="Cuti Tahunan" {{ old('jenis_izin') == 'Cuti Tahunan' ? 'selected' : '' }} class="bg-gray-800 text-white">Cuti Tahunan</option>
                            <option value="Cuti Sakit" {{ old('jenis_izin') == 'Cuti Sakit' ? 'selected' : '' }} class="bg-gray-800 text-white">Cuti Sakit</option>
                            <option value="Cuti karena Alasan Penting" {{ old('jenis_izin') == 'Cuti karena Alasan Penting' ? 'selected' : '' }} class="bg-gray-800 text-white">Cuti karena Alasan Penting</option>
                            <option value="Cuti Melahirkan" {{ old('jenis_izin') == 'Cuti Melahirkan' ? 'selected' : '' }} class="bg-gray-800 text-white">Cuti Melahirkan</option>
                        </select>
                        @error('jenis_izin')
                            <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kontainer untuk pilihan jumlah hari, akan ditampilkan/disembunyikan oleh JS --}}
                    <div id="jumlah_hari_container" class="mb-4 hidden">
                        <label for="jumlah_hari" class="block text-white opacity-90 text-sm font-bold mb-2">Jumlah Hari Izin:</label>
                        <select name="jumlah_hari_select" id="jumlah_hari_select" class="glass-input w-full">
                            <option value="1" class="bg-gray-800 text-white">1 Hari</option>
                            <option value="2" class="bg-gray-800 text-white">2 Hari</option>
                            {{-- Anda bisa menambahkan lebih banyak opsi di sini --}}
                        </select>
                        {{-- Input hidden untuk menyimpan nilai jumlah hari yang sebenarnya --}}
                        <input type="hidden" name="jumlah_hari" id="jumlah_hari_hidden" value="{{ old('jumlah_hari') }}">
                        @error('jumlah_hari')
                            <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Input hidden untuk tanggal selesai, akan diisi oleh JS --}}
                    <input type="hidden" name="end_date" id="end_date_hidden" value="{{ old('end_date') }}">

                    <div class="mb-4">
                        <label for="alasan" class="block text-white opacity-90 text-sm font-bold mb-2">Alasan:</label>
                        <textarea name="alasan" id="alasan" rows="4"
                                    class="glass-input w-full"
                                    placeholder="Jelaskan alasan izin Anda..." required>{{ old('alasan') }}</textarea>
                        @error('alasan')
                            <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="alamat_cuti" class="block text-white opacity-90 text-sm font-bold mb-2">Alamat Selama Menjalankan Cuti:</label>
                        <textarea name="alamat_cuti" id="alamat_cuti" rows="3"
                                    class="glass-input w-full"
                                    placeholder="Contoh: Rumah orang tua di Bandung">{{ old('alamat_cuti') }}</textarea>
                        @error('alamat_cuti')
                            <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- START: Tambahan untuk Bukti Terlampir --}}
                    <div class="mb-6">
                        <label for="bukti_terlampir" class="block text-white opacity-90 text-sm font-bold mb-2">Bukti Terlampir (Opsional, Gambar/PDF):</label>
                        <input type="file" name="bukti_terlampir" id="bukti_terlampir"
                               class="glass-input w-full p-2 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500/50 text-white opacity-90 file:mr-4 file:py-2 file:px-4
                                      file:rounded-full file:border-0 file:text-sm file:font-semibold
                                      file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100 cursor-pointer">
                        <p class="text-gray-400 text-xs mt-1">Format yang diizinkan: JPG, JPEG, PNG, GIF, PDF. Ukuran maksimum: 2MB.</p>
                        @error('bukti_terlampir')
                            <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    {{-- END: Tambahan untuk Bukti Terlampir --}}

                    <div class="flex items-center justify-end">
                        <button type="submit"
                                class="glass-button-show">
                            Ajukan Izin
                        </button>
                    </div>
                </form>
            </div>

            {{-- Kartu Riwayat Pengajuan Izin dengan Glassmorphism --}}
            <div class="glass-card p-6 rounded-lg shadow-md mt-6">
                <h3 class="text-xl font-semibold text-white mb-4">Riwayat Pengajuan Izin Anda</h3>
                <div class="overflow-x-auto glass-table-wrapper">
                    <table class="min-w-full text-sm glass-table">
                        <thead>
                            <tr>
                                <th class="px-4 py-2">Tanggal Mulai</th>
                                <th class="px-4 py-2">Tanggal Selesai</th>
                                <th class="px-4 py-2">Jumlah Hari</th>
                                <th class="px-4 py-2">Jenis Izin</th>
                                <th class="px-4 py-2">Alasan</th>
                                <th class="px-4 py-2">Alamat Cuti</th>
                                <th class="px-4 py-2">Status</th>
                                {{-- START: Tambahan Kolom Bukti Terlampir --}}
                                <th class="px-4 py-2">Bukti</th>
                                {{-- END: Tambahan Kolom Bukti Terlampir --}}
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($izins as $izin)
                                <tr>
                                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($izin->start_date)->format('d-m-Y') }}</td>
                                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($izin->end_date)->format('d-m-Y') }}</td>
                                    <td class="px-4 py-2">{{ $izin->jumlah_hari }} hari</td>
                                    <td class="px-4 py-2">{{ $izin->jenis_izin ?? '-' }}</td>
                                    <td class="px-4 py-2">{{ $izin->alasan }}</td>
                                    <td class="px-4 py-2">{{ $izin->alamat_cuti ?? '-' }}</td>
                                    <td class="px-4 py-2">
                                        @if ($izin->status === 'Menunggu')
                                            <span class="text-yellow-400 font-semibold">Menunggu</span>
                                        @elseif ($izin->status === 'Disetujui')
                                            <span class="text-green-400 font-semibold">Disetujui</span>
                                        @else
                                            <span class="text-red-400 font-semibold">Ditolak</span>
                                        @endif
                                    </td>
                                    {{-- START: Tampilkan Link Bukti Terlampir --}}
                                    <td class="px-4 py-2">
                                        @if ($izin->bukti_path)
                                            <a href="{{ Storage::url($izin->bukti_path) }}" target="_blank" class="text-blue-400 hover:underline">Lihat Bukti</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    {{-- END: Tampilkan Link Bukti Terlampir --}}
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-4 text-center text-white opacity-80">Belum ada riwayat pengajuan izin.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const jenisIzinSelect = document.getElementById('jenis_izin');
            const jumlahHariContainer = document.getElementById('jumlah_hari_container');
            const jumlahHariSelect = document.getElementById('jumlah_hari_select');
            const jumlahHariHidden = document.getElementById('jumlah_hari_hidden');
            const startDateInput = document.getElementById('start_date');
            const endDateHidden = document.getElementById('end_date_hidden');

            function calculateEndDate() {
                const startDateValue = startDateInput.value;
                let jumlahHari = parseInt(jumlahHariHidden.value);

                if (startDateValue && !isNaN(jumlahHari) && jumlahHari > 0) {
                    const startDate = new Date(startDateValue);
                    // Clone date to avoid modifying the original
                    const endDate = new Date(startDate);
                    // Add (jumlahHari - 1) days because the start day is included
                    endDate.setDate(startDate.getDate() + jumlahHari - 1);
                    endDateHidden.value = endDate.toISOString().split('T')[0];
                } else {
                    endDateHidden.value = ''; // Clear if conditions not met
                }
            }

            function handleJenisIzinChange() {
                const selectedJenisIzin = jenisIzinSelect.value;

                // Reset state
                jumlahHariContainer.classList.add('hidden');
                jumlahHariSelect.removeAttribute('required'); // Remove required for select
                jumlahHariSelect.value = '1'; // Default to 1 for select
                jumlahHariHidden.value = ''; // Clear hidden value

                if (selectedJenisIzin === 'Cuti Tahunan' || selectedJenisIzin === 'Cuti Sakit') {
                    jumlahHariContainer.classList.remove('hidden');
                    jumlahHariSelect.setAttribute('required', 'required'); // Add required for select
                    jumlahHariHidden.value = jumlahHariSelect.value; // Sync hidden with select
                } else if (selectedJenisIzin === 'Cuti karena Alasan Penting') {
                    jumlahHariHidden.value = '1';
                } else if (selectedJenisIzin === 'Cuti Melahirkan') {
                    jumlahHariHidden.value = '30';
                }

                calculateEndDate();
            }

            // Event Listeners
            jenisIzinSelect.addEventListener('change', handleJenisIzinChange);
            jumlahHariSelect.addEventListener('change', function() {
                jumlahHariHidden.value = jumlahHariSelect.value; // Update hidden when select changes
                calculateEndDate();
            });
            startDateInput.addEventListener('change', calculateEndDate);

            // Initial call to set correct state on page load (e.g., if old() values exist)
            handleJenisIzinChange();
        });
    </script>
    @endpush
</x-app-layout>
