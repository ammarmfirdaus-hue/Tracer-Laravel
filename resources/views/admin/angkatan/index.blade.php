@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="font-weight-bold text-primary mb-0">Kelola Angkatan</h4>
        <a href="{{ route('admin.angkatan.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus mr-1"></i> Tambah Angkatan
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Angkatan</th>
                            <th>Tahun Masuk</th>
                            <th>Tahun Lulus</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($angkatan as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>Angkatan {{ $row->nomor_angkatan }}</td>
                                <td>{{ $row->tahun_masuk }}</td>
                                <td>{{ $row->tahun_lulus }}</td>
                                <td>
                                    <a href="{{ route('admin.angkatan.edit', $row->id_angkatan) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.angkatan.destroy', $row->id_angkatan) }}" style="display:inline;" onsubmit="return confirm('Hapus angkatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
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
