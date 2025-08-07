<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi Bulanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 15px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
        }
        .header-title {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
        }
        .subheader-title {
            font-size: 14px;
            text-align: left;
        }
    </style>
</head>
<body>

@if ($pegawai)
    <table>
    <tr>
        <td colspan="7" class="header-title">Rekap Absensi Bulanan</td>
    </tr>
    <tr>
        <td colspan="7" class="subheader-title">Nama Pegawai: {{ $pegawai->name }}</td>
    </tr>
    <tr>
        <td colspan="7" class="subheader-title">
            Bulan:
            {{-- Karena $bulan sudah pasti ada dan merupakan string, kita bisa langsung menggunakannya --}}
            @if ($bulan)
                {{ \Carbon\Carbon::parse($bulan)->isoFormat('MMMM YYYY') }}
            @else
                Bulan tidak diketahui
            @endif
        </td>
    </tr>
    <tr><td colspan="7" style="height: 10px;"></td></tr>
</table>


    <table>
        <thead>
            <tr>
                <th style="width: 100px;">Tanggal</th>
                <th style="width: 80px;">Jam Masuk</th>
                <th style="width: 150px;">Lokasi Masuk</th>
                <th style="width: 80px;">Jam Pulang</th>
                <th style="width: 150px;">Lokasi Pulang</th>
                <th style="width: 100px;">Status</th>
                <th style="width: 200px;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tanggalList as $tanggalStr)
                @php
                    $data = $absensi[$tanggalStr] ?? null;
                    $tanggal = \Carbon\Carbon::parse($tanggalStr);
                @endphp
                <tr>
                    <td>{{ $tanggal->isoFormat('D-M-Y (dddd)') }}</td>
                    <td>{{ $data->jam_masuk ?? '-' }}</td>
                    <td>{{ $data->latitude_masuk ? 'Lokasi Tersedia' : '-' }}</td>
                    <td>{{ $data->jam_pulang ?? '-' }}</td>
                    <td>{{ $data->latitude_pulang ? 'Lokasi Tersedia' : '-' }}</td>
                    <td>{{ $data->status_display ?? '-' }}</td>
                    <td>{{ $data->keterangan_display ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>Silakan pilih pegawai dan bulan untuk melihat rekap absensi.</p>
@endif

</body>
</html>