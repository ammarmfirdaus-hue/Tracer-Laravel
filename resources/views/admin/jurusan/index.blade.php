@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-cubes mr-2"></i> Daftar Jurusan
            </h5>
            <a href="{{ route('admin.jurusan.create') }}" class="btn btn-primary btn-sm shadow-sm">
                <i class="fas fa-plus mr-1"></i> Tambah Jurusan
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-enhanced" width="100%">
                    <thead>
                        <tr>
                            <th width="8%">NO</th>
                            <th width="15%">INISIAL</th>
                            <th>NAMA JURUSAN</th>
                            <th width="15%">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jurusan as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td><span class="badge badge-primary px-3 py-2">{{ $row->inisial }}</span></td>
                                <td class="font-weight-bold text-dark">{{ $row->nama_jurusan }}</td>
                                <td>
                                    <div class="btn-group-actions">
                                        <a href="{{ route('admin.jurusan.edit', $row->id_jurusan) }}" class="btn btn-warning btn-sm shadow-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.jurusan.destroy', $row->id_jurusan) }}" style="display:inline;" data-confirm="Hapus jurusan ini?" data-confirm-title="Hapus Jurusan?" data-confirm-text="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm shadow-sm" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
