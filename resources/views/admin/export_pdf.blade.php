<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Tracer Study</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background: #f0f0f0; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 15px;">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
    </div>
    <h2>Laporan Tracer Study - SMK Mitra Industri MM2100</h2>
    <p>Angkatan: {{ $nama_angkatan }} | Jurusan: {{ $nama_jurusan }} | Tanggal: {{ $tanggal }}</p>
    <p>Total Alumni Aktif: {{ $total_alumni }} | Sudah Mengisi: {{ $total_sudah_mengisi }} | Belum Mengisi: {{ $total_belum_mengisi }} | Aktivitas Paralel: {{ $total_aktivitas_ganda }}</p>
    <p>Bekerja: {{ $status_count['bekerja'] }} | Kuliah: {{ $status_count['kuliah'] }} | Wirausaha: {{ $status_count['wirausaha'] }} | Magang: {{ $status_count['magang'] }} | Belum Bekerja/Kuliah: {{ $status_count['belum'] }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Gender</th>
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
                    <td>{{ $row->nama_jurusan ?? '-' }}</td>
                    <td>{{ $row->nomor_angkatan ? 'Angkatan '.$row->nomor_angkatan : '-' }}</td>
                    <td>{{ $row->status_label ?? ($row->status ? ucfirst($row->status) : 'Belum Mengisi') }}</td>
                    <td>{{ $row->no_hp ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
