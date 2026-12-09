@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="font-weight-bold text-primary mb-0">Laporan Tracer Study</h4>
        <div>
            <a href="{{ route('admin.laporan.export.excel', ['angkatan' => $selected_angkatan, 'jurusan' => $selected_jurusan]) }}" class="btn btn-success btn-sm mr-1">
                <i class="fas fa-file-excel mr-1"></i> Export Excel
            </a>
            <a href="{{ route('admin.laporan.export.pdf', ['angkatan' => $selected_angkatan, 'jurusan' => $selected_jurusan]) }}" target="_blank" class="btn btn-danger btn-sm">
                <i class="fas fa-file-pdf mr-1"></i> Export PDF
            </a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.laporan') }}" class="row align-items-end">
                <div class="col-md-4 mb-2">
                    <label>Filter Angkatan</label>
                    <select name="angkatan" class="form-control">
                        <option value="">Semua Angkatan</option>
                        @foreach($angkatan_list as $a)
                            <option value="{{ $a->id_angkatan }}" {{ (string) $selected_angkatan === (string) $a->id_angkatan ? 'selected' : '' }}>
                                Angkatan {{ $a->nomor_angkatan }} ({{ $a->tahun_masuk }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-2">
                    <label>Filter Jurusan</label>
                    <select name="jurusan" class="form-control">
                        <option value="">Semua Jurusan</option>
                        @foreach($jurusan_list as $j)
                            <option value="{{ $j->id_jurusan }}" {{ (string) $selected_jurusan === (string) $j->id_jurusan ? 'selected' : '' }}>
                                {{ $j->nama_jurusan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-2">
                    <button type="submit" class="btn btn-primary mr-1">Filter</button>
                    <a href="{{ route('admin.laporan') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-2 mb-2"><div class="card border-left-dark p-3"><strong>Total Alumni</strong><h4>{{ $total_alumni }}</h4></div></div>
        <div class="col-md-2 mb-2"><div class="card border-left-primary p-3"><strong>Bekerja</strong><h4>{{ $status_count['bekerja'] }}</h4></div></div>
        <div class="col-md-2 mb-2"><div class="card border-left-success p-3"><strong>Kuliah</strong><h4>{{ $status_count['kuliah'] }}</h4></div></div>
        <div class="col-md-2 mb-2"><div class="card border-left-info p-3"><strong>Wirausaha</strong><h4>{{ $status_count['wirausaha'] }}</h4></div></div>
        <div class="col-md-2 mb-2"><div class="card border-left-warning p-3"><strong>Magang</strong><h4>{{ $status_count['magang'] }}</h4></div></div>
        <div class="col-md-2 mb-2"><div class="card border-left-danger p-3"><strong>Belum</strong><h4>{{ $status_count['belum'] }}</h4></div></div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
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
                        @forelse($alumni_list as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $row->nama }}</td>
                                <td>{{ $row->gender }}</td>
                                <td>{{ $row->nama_jurusan ?? '-' }}</td>
                                <td>{{ $row->nomor_angkatan ? 'Angkatan '.$row->nomor_angkatan : '-' }}</td>
                                <td>{{ $row->status ? ucfirst($row->status) : 'Belum Mengisi' }}</td>
                                <td>{{ $row->no_hp ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
