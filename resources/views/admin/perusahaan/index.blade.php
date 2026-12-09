@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="font-weight-bold text-primary mb-0">Kelola Perusahaan</h4>
        <div>
            <a href="{{ route('admin.perusahaan.import') }}" class="btn btn-success btn-sm mr-1">
                <i class="fas fa-file-excel mr-1"></i> Import Excel/CSV
            </a>
            <a href="{{ route('admin.perusahaan.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i> Tambah Perusahaan
            </a>
        </div>
    </div>

    @if(session('import_errors'))
        <div class="alert alert-warning">
            <strong>Beberapa baris dilewati:</strong>
            <ul class="mb-0">
                @foreach(session('import_errors') as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Perusahaan</th>
                            <th>Alamat</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($perusahaan as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $row->nama_perusahaan }}</td>
                                <td>{{ $row->alamat_perusahaan }}</td>
                                <td><span class="badge badge-info">{{ $row->kategori_perusahaan }}</span></td>
                                <td>
                                    <a href="{{ route('admin.perusahaan.edit', $row->id_perusahaan) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.perusahaan.destroy', $row->id_perusahaan) }}" style="display:inline;" onsubmit="return confirm('Hapus perusahaan ini?')">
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
