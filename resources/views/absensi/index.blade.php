<x-app-layout>
    <x-slot name="header">
        {{-- Mengubah warna teks header menjadi putih --}}
        <h2 class="font-semibold text-2xl text-white leading-tight">
            {{ __('Absensi Hari Ini') }}
        </h2>
    </x-slot>

    <div class="py-10"> {{-- Mengubah py-12 menjadi py-10 untuk konsistensi --}}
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

            {{-- Desain elemen baru untuk jam real-time --}}
            <div class="glass-card text-center p-6 mb-6">
                <p class="text-white text-lg font-semibold mb-2">Waktu Saat Ini:</p>
                <div id="realTimeClock" class="text-white text-5xl font-extrabold tracking-wide drop-shadow-lg">
                    <!-- Jam real-time akan ditampilkan di sini -->
                </div>
            </div>

            {{-- Kartu Status Absensi dengan Glassmorphism --}}
            <div class="glass-card shadow-md rounded-lg overflow-hidden p-6">
    <div class="mb-6">
        <h3 class="text-xl font-semibold text-white mb-4">Status Absensi</h3>
        {{-- Mengubah grid menjadi 2 kolom dengan jarak yang lebih baik --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-8 text-white opacity-90">

            {{-- Setiap item sekarang memiliki barisnya sendiri --}}
            <div class="flex items-center">
                <span class="font-medium min-w-[120px]">Tanggal:</span> 
                <span>{{ now()->format('d-m-Y') }}</span>
            </div>

                        {{-- Keterangan juga dalam baris baru --}}
            <div class="flex items-center">
                <span class="font-medium min-w-[120px]">Keterangan:</span>
                @php $keterangan = $absenHariIni?->keterangan_display ?? '-'; @endphp
                <span class="font-semibold
                    @if($keterangan === 'Hadir') text-green-400
                    @elseif($keterangan === 'Izin') text-yellow-400
                    @elseif($keterangan === 'Tidak Hadir') text-red-400
                    @elseif($keterangan === 'Pending') text-blue-400
                    @endif">
                    {{ $keterangan }}
                </span>
            </div>

            <div class="flex items-center">
                <span class="font-medium min-w-[120px]">Jam Masuk:</span> 
                <span>{{ $absenHariIni?->jam_masuk ? \Carbon\Carbon::parse($absenHariIni->jam_masuk)->format('H:i:s') : '-' }}</span>
            </div>

            {{-- Menggabungkan Status dan durasi keterlambatan dalam satu elemen dengan spasi yang diatur --}}
            <div class="flex items-center">
                <span class="font-medium min-w-[120px]">Status:</span>
                <span class="font-semibold
                    @if($absenHariIni?->status_display === 'Terlambat') text-red-400
                    @elseif($absenHariIni?->status_display === 'Tepat Waktu') text-green-400
                    @endif">
                    {{ $absenHariIni?->status_display ?? '-' }}
                </span>
                @if ($absenHariIni?->status_display === 'Terlambat' && $absenHariIni?->lama_terlambat_display)
                    <span class="text-red-400 text-xs opacity-80 ml-1">({{ $absenHariIni->lama_terlambat_display }})</span>
                @endif
            </div>

            <div class="flex items-center">
                <span class="font-medium min-w-[120px]">Jam Pulang:</span> 
                <span>{{ $absenHariIni?->jam_pulang ? \Carbon\Carbon::parse($absenHariIni->jam_pulang)->format('H:i:s') : '-' }}</span>
            </div>
            
            {{-- Bagian Lokasi Masuk dan Pulang tetap dipertahankan dengan col-span-2 --}}
            @if ($absenHariIni && $absenHariIni->latitude_masuk && $absenHariIni->longitude_masuk)
                <div class="sm:col-span-2 flex items-center gap-1 text-white opacity-80">
                    <span class="font-medium">Lokasi Masuk:</span>
                    <span>Lat: {{ $absenHariIni->latitude_masuk }}, Lon: {{ $absenHariIni->longitude_masuk }}</span>
                    <a href="http://maps.google.com/?q={{ $absenHariIni->latitude_masuk }},{{ $absenHariIni->longitude_masuk }}" target="_blank" class="text-blue-400 hover:underline ml-2">Lihat di Peta</a>
                </div>
            @endif
            @if ($absenHariIni && $absenHariIni->latitude_pulang && $absenHariIni->longitude_pulang)
                <div class="sm:col-span-2 flex items-center gap-1 text-white opacity-80">
                    <span class="font-medium">Lokasi Pulang:</span>
                    <span>Lat: {{ $absenHariIni->latitude_pulang }}, Lon: {{ $absenHariIni->longitude_pulang }}</span>
                    <a href="http://maps.google.com/?q={{ $absenHariIni->latitude_pulang }},{{ $absenHariIni->longitude_pulang }}" target="_blank" class="text-blue-400 hover:underline ml-2">Lihat di Peta</a>
                </div>
            @endif

        </div>
    </div>

                {{-- Area untuk menampilkan status pengambilan lokasi --}}
                <div id="locationStatus" class="text-center text-sm font-medium text-white opacity-80 mb-4" style="display: none;">
                    <!-- Pesan status lokasi akan ditampilkan di sini -->
                </div>

                <form id="absensiForm" action="{{ route('absensi.store') }}" method="POST" class="mt-6">
                    @csrf
                    {{-- Input tersembunyi untuk menyimpan data lokasi --}}
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">
                    <input type="hidden" name="accuracy" id="accuracy">

                    {{-- START: Kondisi baru untuk mengecek izin disetujui --}}
                    @if ($izinDisetujui)
                        <div class="glass-card bg-yellow-500/20 text-yellow-200 font-semibold text-center py-4 px-2 rounded-lg border border-yellow-500/30 shadow-md">
                            Anda memiliki pengajuan izin yang sudah disetujui untuk hari ini. Absensi tidak diperlukan.
                        </div>
                    {{-- END: Kondisi baru untuk mengecek izin disetujui --}}
                    @else
                        {{-- Logika tombol absen yang sudah ada --}}
                        @if (!$absenHariIni || !$absenHariIni->jam_masuk)
                            <button type="submit" id="absenButton"
                                class="w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-semibold rounded-full shadow-lg transform hover:scale-105 transition ease-in-out duration-300">
                                Absen Masuk
                            </button>
                        @elseif (!$absenHariIni->jam_pulang)
                            <button type="submit" id="absenButton"
                                class="w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-red-500 to-rose-600 hover:from-red-600 hover:to-rose-700 text-white font-semibold rounded-full shadow-lg transform hover:scale-105 transition ease-in-out duration-300">
                                Absen Pulang
                            </button>
                        @else
                            <div class="text-green-400 font-semibold text-center glass-card p-4 rounded-lg">
                                Kamu sudah absen lengkap hari ini.
                            </div>
                        @endif
                    @endif
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const absensiForm = document.getElementById('absensiForm');
            const absenButton = document.getElementById('absenButton');
            const latitudeInput = document.getElementById('latitude');
            const longitudeInput = document.getElementById('longitude');
            const accuracyInput = document.getElementById('accuracy');
            const locationStatusDiv = document.getElementById('locationStatus');
            // Mengarahkan ke elemen jam real-time yang baru
            const realTimeClockSpan = document.getElementById('realTimeClock');

            // --- Konfigurasi Akurasi ---
            const MIN_ACCURACY_THRESHOLD = 50; // Batas akurasi minimum dalam meter. Misalnya, 50 meter.
                                                 // Absensi akan ditolak jika akurasi di atas nilai ini.
            const GEOLOCATION_TIMEOUT = 15000; // Batas waktu pengambilan lokasi dalam milidetik (15 detik)
            const GEOLOCATION_MAX_AGE = 5000;  // Izinkan penggunaan lokasi cache hingga 5 detik yang lalu

            // Fungsi untuk memperbarui pesan status lokasi
            function updateLocationStatus(message, type = 'info') {
                locationStatusDiv.textContent = message;
                locationStatusDiv.style.display = 'block';
                // Menggunakan warna yang konsisten dengan tema Glassmorphism
                locationStatusDiv.className = 'text-center text-sm font-medium mb-4 ' +
                    (type === 'error' ? 'text-red-400' : (type === 'success' ? 'text-green-400' : 'text-white opacity-80'));
            }

            // Fungsi untuk memperbarui jam real-time
            function updateRealTimeClock() {
                const now = new Date();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const seconds = String(now.getSeconds()).padStart(2, '0');
                realTimeClockSpan.textContent = `${hours}:${minutes}:${seconds}`;
            }

            // Panggil fungsi updateRealTimeClock setiap detik
            setInterval(updateRealTimeClock, 1000);
            // Panggil sekali saat DOMContentLoaded untuk menampilkan jam segera
            updateRealTimeClock();


            // Hanya tambahkan event listener jika tombol absen ada
            if (absenButton) {
                absensiForm.addEventListener('submit', function(event) {
                    event.preventDefault(); // Mencegah form submit langsung

                    const originalButtonText = absenButton.textContent;
                    absenButton.disabled = true;
                    updateLocationStatus('Mengambil lokasi Anda, mohon tunggu...', 'info');

                    if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition(
                            function(position) {
                                const lat = position.coords.latitude;
                                const lon = position.coords.longitude;
                                const accuracy = position.coords.accuracy;

                                latitudeInput.value = lat;
                                longitudeInput.value = lon;
                                accuracyInput.value = accuracy;

                                console.log("Lokasi berhasil didapatkan:", { latitude: lat, longitude: lon, accuracy: accuracy });

                                if (accuracy > MIN_ACCURACY_THRESHOLD) {
                                    // Lokasi terlalu tidak akurat
                                    updateLocationStatus(`Lokasi terlalu tidak akurat (akurasi: ${accuracy.toFixed(2)} meter). Mohon coba lagi di area terbuka.`, 'error');
                                    absenButton.disabled = false;
                                    absenButton.textContent = originalButtonText;
                                } else {
                                    // Lokasi cukup akurat, lanjutkan submit
                                    updateLocationStatus(`Lokasi ditemukan! Lat: ${lat}, Lon: ${lon}, Akurasi: ${accuracy.toFixed(2)} meter.`, 'success');
                                    absensiForm.submit();
                                }
                            },
                            function(error) {
                                console.error("Error getting geolocation:", error);
                                let errorMessage = "Gagal mendapatkan lokasi Anda.";
                                switch(error.code) {
                                    case error.PERMISSION_DENIED:
                                        errorMessage += " Mohon izinkan akses lokasi di browser Anda.";
                                        break;
                                    case error.POSITION_UNAVAILABLE:
                                        errorMessage += " Informasi lokasi tidak tersedia.";
                                        break;
                                    case error.TIMEOUT:
                                        errorMessage += " Permintaan lokasi habis waktu. Pastikan GPS aktif dan sinyal bagus.";
                                        break;
                                    case error.UNKNOWN_ERROR:
                                        errorMessage += " Terjadi kesalahan yang tidak diketahui.";
                                        break;
                                }
                                updateLocationStatus(errorMessage + " Absensi tidak dapat diproses.", 'error');
                                absenButton.disabled = false;
                                absenButton.textContent = originalButtonText;
                            },
                            {
                                enableHighAccuracy: true, // Mencoba mendapatkan lokasi seakurat mungkin
                                timeout: GEOLOCATION_TIMEOUT, // Batas waktu yang lebih lama (15 detik)
                                maximumAge: GEOLOCATION_MAX_AGE // Izinkan penggunaan lokasi cache hingga 5 detik yang lalu
                            }
                        );
                    } else {
                        updateLocationStatus("Browser Anda tidak mendukung Geolocation API. Absensi tidak dapat diproses.", 'error');
                        absenButton.disabled = false;
                        absenButton.textContent = originalButtonText;
                    }
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
