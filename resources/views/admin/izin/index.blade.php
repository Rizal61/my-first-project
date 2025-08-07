<x-app-layout>
    <x-slot name="header">
        {{-- Mengubah warna teks header menjadi putih --}}
        <h2 class="text-2xl font-semibold text-white leading-tight">
            {{ __('Pengajuan Izin Pegawai') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                {{-- Pesan sukses dengan gaya Glassmorphism --}}
                <div class="glass-card bg-green-500/20 text-green-200 px-4 py-3 rounded-lg mb-4 border border-green-500/30 shadow-md">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Form Filter Pengajuan Izin dengan Glassmorphism -->
            <form method="GET" action="{{ route('admin.izin.index') }}" class="glass-card p-6 rounded-lg shadow-xl flex flex-wrap items-end gap-4 mb-6">
                <div class="flex-grow">
                    <label for="start_date_filter" class="text-white opacity-90 font-medium mb-1 block">Filter Tanggal Mulai Izin:</label>
                    <input type="date" name="start_date_filter" id="start_date_filter"
                        value="{{ request('start_date_filter', now()->toDateString()) }}"
                        class="glass-form-input w-full">
                </div>

                <div class="flex-grow">
                    <label for="user_id" class="text-white opacity-90 font-medium mb-1 block">Pilih Pegawai:</label>
                    <select name="user_id" id="user_id" class="glass-form-input w-full">
                        <option value="" class="bg-gray-800 text-white">Semua Pegawai</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }} class="bg-gray-800 text-white">
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="pt-6">
                    <button type="submit"
                        class="glass-button-show">
                        Tampilkan
                    </button>
                </div>
            </form>

            {{-- Tabel Pengajuan Izin dengan Glassmorphism --}}
            <div class="glass-card p-6 rounded-lg shadow-xl overflow-x-auto">
                <table class="min-w-full text-sm glass-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-2">Nama</th>
                            <th class="px-4 py-2">Tanggal Mulai</th>
                            <th class="px-4 py-2">Tanggal Selesai</th>
                            <th class="px-4 py-2">Jumlah Hari</th>
                            <th class="px-4 py-2">Jenis Izin</th>
                            <th class="px-4 py-2">Alasan</th>
                            <th class="px-4 py-2">Alamat Cuti</th>
                            <th class="px-4 py-2">Status</th>
                            {{-- START: Tambahan Kolom Bukti --}}
                            <th class="px-4 py-2">Bukti</th>
                            {{-- END: Tambahan Kolom Bukti --}}
                            <th class="px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($izins as $izin)
                            <tr>
                                <td class="px-4 py-2">{{ $izin->user->name }}</td>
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
                                {{-- START: Tampilkan Link Bukti --}}
                                <td class="px-4 py-2">
                                    @if ($izin->bukti_path)
                                        <a href="{{ Storage::url($izin->bukti_path) }}" target="_blank" class="text-blue-400 hover:underline">Lihat Bukti</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                {{-- END: Tampilkan Link Bukti --}}
                                <td class="px-4 py-2 space-x-2 whitespace-nowrap">
                                    @if ($izin->status === 'Menunggu')
                                        {{-- Tombol Terima dengan gaya Glassmorphism (hijau) --}}
                                        <form action="{{ route('admin.izin.terima', $izin->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-md text-xs font-semibold transition">Terima</button>
                                        </form>
                                        {{-- Tombol Tolak dengan gaya Glassmorphism (merah) --}}
                                        <form action="{{ route('admin.izin.tolak', $izin->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-xs font-semibold transition">Tolak</button>
                                        </form>
                                    @elseif ($izin->status === 'Disetujui')
                                        {{-- Tombol Export PDF dengan gaya Glassmorphism (biru) --}}
                                        <a href="{{ route('admin.izin.export-surat', $izin->id) }}" target="_blank" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-md text-xs font-semibold transition">
                                            Export PDF
                                        </a>
                                    @else
                                        <span class="text-gray-300">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-4 py-4 text-center text-white opacity-80">Belum ada pengajuan izin yang sesuai dengan filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
