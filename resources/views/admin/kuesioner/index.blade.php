@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="font-weight-bold text-primary mb-3">Kelola Data Kuesioner Alumni</h4>
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Alumni</th>
                            <th>Jurusan</th>
                            <th>Angkatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alumni as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $row->nama }}</td>
                                <td>{{ $row->nama_jurusan ?? '-' }}</td>
                                <td>{{ $row->nomor_angkatan ? 'Angkatan '.$row->nomor_angkatan : '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.kuesioner.detail', $row->id_profile) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye mr-1"></i> Detail Kuesioner
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
