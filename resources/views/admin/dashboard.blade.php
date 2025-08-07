<x-app-layout>
    <x-slot name="header">
        {{-- Mengubah warna teks header menjadi putih --}}
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Kartu Selamat Datang dengan Glassmorphism --}}
            <div class="glass-card p-6 rounded-lg shadow-xl text-white text-center">
                <h3 class="text-3xl sm:text-4xl font-bold mb-4">Selamat datang, <span class="text-blue-300">{{ Auth::user()->name }}</span>!</h3>
            </div>

            {{-- Jam Real-time dengan Glassmorphism --}}
            <div class="glass-card p-6 rounded-lg shadow-xl text-center">
                <h4 class="text-xl font-semibold text-white mb-2">Waktu Saat Ini:</h4>
                <div id="realtime-clock" class="clock-display text-5xl sm:text-6xl md:text-7xl font-bold text-white tracking-wide">
                    <!-- Waktu akan ditampilkan di sini oleh JavaScript -->
                </div>
            </div>

            {{-- Anda bisa menambahkan elemen lain di sini, misalnya grafik sederhana atau tautan cepat --}}
            {{-- Contoh: Kartu Tautan Cepat --}}
            <div class="glass-card p-6 rounded-lg shadow-xl text-white">
                <h4 class="text-xl font-semibold mb-4">Tautan Cepat</h4>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    <a href="{{ route('admin.absensiHariIni') }}" class="block p-4 bg-blue-500/20 rounded-lg hover:bg-blue-500/30 transition text-center font-medium">Absensi Hari Ini</a>
                    <a href="{{ route('admin.rekap') }}" class="block p-4 bg-green-500/20 rounded-lg hover:bg-green-500/30 transition text-center font-medium">Rekap Bulanan</a>
                    <a href="{{ route('admin.rekap.semua') }}" class="block p-4 bg-purple-500/20 rounded-lg hover:bg-purple-500/30 transition text-center font-medium">Rekap Semua</a>
                    <a href="{{ route('admin.pegawai.index') }}" class="block p-4 bg-red-500/20 rounded-lg hover:bg-red-500/30 transition text-center font-medium">Kelola Pegawai</a>
                </div>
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
