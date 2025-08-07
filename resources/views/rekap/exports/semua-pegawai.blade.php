<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Pegawai</th>
            <th>Hadir</th>
            <th>Izin</th>
            <th>Tidak Hadir</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($rekap as $index => $row)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $row['nama'] }}</td>
                <td>{{ $row['hadir'] }}</td>
                <td>{{ $row['izin'] }}</td>
                <td>{{ $row['tidak_hadir'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
