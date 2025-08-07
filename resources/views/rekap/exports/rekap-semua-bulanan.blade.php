<table>
    <thead>
        <tr>
            <th colspan="{{ 2 + count($tanggalList) }}" style="text-align: center; font-weight: bold; font-size: 16px;">
                Rekap Absensi Semua Pegawai Bulan {{ \Carbon\Carbon::parse($bulan)->isoFormat('MMMM YYYY') }}
            </th>
        </tr>
        <tr>
            <th>No</th>
            <th>Nama</th>
            @foreach ($tanggalList as $tanggal)
                <th>{{ \Carbon\Carbon::parse($tanggal)->format('d') }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $i => $user)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $user->name }}</td>
                @foreach ($tanggalList as $tanggal)
                    @php
                        $data = $absensi[$user->id][$tanggal] ?? null;
                        $keterangan = $data ? ($data->keterangan_display ?? '-') : '-';
                        $status = $data ? ($data->status_display ?? '-') : '-';

                        // Tentukan teks yang akan ditampilkan di sel
                        $displayText = $keterangan;
                        if ($status && $status !== '-' && $status !== $keterangan) {
                            $displayText .= " ($status)";
                        }
                    @endphp
                    <td>{{ $displayText }}</td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>