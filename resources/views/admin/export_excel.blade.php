<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tracer Study</title>
</head>
<body>
    <h2>Laporan Tracer Study - SMK Mitra Industri MM2100</h2>
    <p>Angkatan: {{ $nama_angkatan }} | Jurusan: {{ $nama_jurusan }} | Tanggal: {{ $tanggal }}</p>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Gender</th>
                <th>NISN</th>
                <th>Jurusan</th>
                <th>Angkatan</th>
                <th>Status</th>
                <th>No. HP</th>
            </tr>
        </thead>
        <tbody>
            @foreach($alumni_list as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->nama }}</td>
                    <td>{{ $row->gender }}</td>
                    <td>{{ $row->nisn }}</td>
                    <td>{{ $row->nama_jurusan ?? '-' }}</td>
                    <td>{{ $row->nomor_angkatan ?? '-' }}</td>
                    <td>{{ $row->status_label ?? ($row->status ? ucfirst($row->status) : 'Belum Mengisi') }}</td>
                    <td>{{ $row->no_hp ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
