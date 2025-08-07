<x-app-layout>
    <x-slot name="header">
        {{-- Mengubah warna teks header menjadi putih --}}
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Dashboard Pegawai') }}
        </h2>
    </x-slot>

    <div class="py-10"> {{-- Mengubah py-12 menjadi py-10 untuk konsistensi --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Kartu Selamat Datang dengan Glassmorphism --}}
            <div class="glass-card p-6 rounded-lg shadow-xl text-white text-center">
                <h3 class="text-3xl sm:text-4xl font-bold mb-4">Selamat datang, <span class="text-blue-300">{{ Auth::user()->name }}</span>!</h3>
                <p class="text-lg opacity-80">Siap untuk hari ini?</p>
            </div>

            {{-- Jam Real-time dengan Glassmorphism --}}
            <div class="glass-card p-6 rounded-lg shadow-xl text-center">
                <h4 class="text-xl font-semibold text-white mb-2">Waktu Saat Ini:</h4>
                <div id="realtime-clock" class="clock-display text-5xl sm:text-6xl md:text-7xl font-bold text-white tracking-wide">
                    <!-- Waktu akan ditampilkan di sini oleh JavaScript -->
                </div>
            </div>

            {{-- Kartu Aksi Cepat untuk Pegawai --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {{-- Tombol Absen Masuk --}}
                <a href="{{ route('absensi.index') }}" class="glass-card p-6 rounded-lg shadow-xl text-center text-white block transform hover:scale-105 transition ease-in-out duration-300">
                    <h4 class="text-xl font-semibold opacity-90 mb-2">Absen Masuk</h4>
                    <p class="text-5xl text-green-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="h-16 w-16 mx-auto" viewBox="0 0 16 16">
                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
                        </svg>
                    </p>
                </a>

                {{-- Tombol Absen Pulang --}}
                <a href="{{ route('absensi.index') }}" class="glass-card p-6 rounded-lg shadow-xl text-center text-white block transform hover:scale-105 transition ease-in-out duration-300">
                    <h4 class="text-xl font-semibold opacity-90 mb-2">Absen Pulang</h4>
                    <p class="text-5xl text-red-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="h-16 w-16 mx-auto" viewBox="0 0 16 16">
                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                            <path d="M4 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 4 8"/>
                        </svg>
                    </p>
                </a>

                {{-- Tombol Ajukan Izin --}}
                <a href="{{ route('izin.index') }}" class="glass-card p-6 rounded-lg shadow-xl text-center text-white block transform hover:scale-105 transition ease-in-out duration-300">
                    <h4 class="text-xl font-semibold opacity-90 mb-2">Ajukan Izin</h4>
                    <p class="text-5xl text-yellow-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="h-16 w-16 mx-auto" viewBox="0 0 16 16">
                            <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                            <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                        </svg>
                    </p>
                </a>

                {{-- Tombol Lihat Rekap Absensi (Personal) --}}
                {{-- PERUBAHAN DI SINI: Mengarahkan ke route absensi.rekapPegawai --}}
                <a href="{{ route('absensi.rekapPegawai') }}" class="glass-card p-6 rounded-lg shadow-xl text-center text-white block transform hover:scale-105 transition ease-in-out duration-300">
                    <h4 class="text-xl font-semibold opacity-90 mb-2">Rekap Absensi</h4>
                    <p class="text-5xl text-purple-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="h-16 w-16 mx-auto" viewBox="0 0 16 16">
                            <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0"/>
                            <path d="M11 2H9c-.623 0-1.162.295-1.557.756L5.6 6H2a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h6.118a4 4 0 0 1-.765-1H2v-6h3.6c.623 0 1.162-.295 1.557-.756L8.4 2H11V.5c0-.276.224-.5.5-.5h1a.5.5 0 0 1 .5.5V2h1.5a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5H13v1.5a.5.5 0 0 1-.5.5h-2A.5.5 0 0 1 10 6.5V5H8.4L9.957 3.244A1.5 1.5 0 0 0 11 2"/>
                        </svg>
                    </p>
                </a>
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('realtime-clock').textContent = `${hours}:${minutes}:${seconds}`;
        }

        // Update the clock every second
        setInterval(updateClock, 1000);

        // Initial call to display time immediately
        updateClock();
    </script>
    @endpush
</x-app-layout>
