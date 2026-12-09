@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="font-weight-bold text-primary mb-3">Data Alumni</h4>
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Jurusan</th>
                            <th>Angkatan</th>
                            <th>No. HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alumni as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $row->nama }}</td>
                                <td>{{ $row->email }}</td>
                                <td>{{ $row->nama_jurusan ?? '-' }}</td>
                                <td>{{ $row->nomor_angkatan ? 'Angkatan '.$row->nomor_angkatan : '-' }}</td>
                                <td>{{ $row->no_hp ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.alumni.edit', $row->id_profile) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.alumni.destroy', $row->id_profile) }}" style="display:inline;" onsubmit="return confirm('Hapus data alumni ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center">Belum ada data alumni</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
