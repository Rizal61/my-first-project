<h2 style="text-align: center; font-weight: bold; font-size: 18px; margin-bottom: 20px;">
    Rekap Absensi Harian - Bulan {{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}
</h2>

<table border="1">
    <thead>
        <tr>
            <th>Nama Pegawai</th>
            @foreach ($tanggalList as $tanggal)
                <th>{{ \Carbon\Carbon::parse($tanggal)->format('d') }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach ($rekap as $baris)
            <tr>
                <td>{{ $baris['nama'] }}</td>
                @foreach ($tanggalList as $tanggal)
                    <td>{{ $baris[$tanggal] }}</td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>
