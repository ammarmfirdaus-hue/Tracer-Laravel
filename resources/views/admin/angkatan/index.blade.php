@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-tags mr-2"></i> Daftar Angkatan
            </h5>
            <a href="{{ route('admin.angkatan.create') }}" class="btn btn-primary btn-sm shadow-sm">
                <i class="fas fa-plus mr-1"></i> Tambah Angkatan
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-enhanced" width="100%">
                    <thead>
                        <tr>
                            <th width="8%">NO</th>
                            <th>NOMOR ANGKATAN</th>
                            <th>TAHUN MASUK</th>
                            <th>TAHUN LULUS</th>
                            <th width="15%">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($angkatan as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td><span class="badge badge-info px-3 py-2">Angkatan {{ $row->nomor_angkatan }}</span></td>
                                <td>{{ $row->tahun_masuk }}</td>
                                <td>{{ $row->tahun_lulus }}</td>
                                <td>
                                    <div class="btn-group-actions">
                                        <a href="{{ route('admin.angkatan.edit', $row->id_angkatan) }}" class="btn btn-warning btn-sm shadow-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.angkatan.destroy', $row->id_angkatan) }}" style="display:inline;" data-confirm="Hapus angkatan ini?" data-confirm-title="Hapus Angkatan?" data-confirm-text="Ya, Hapus">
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
                            <tr><td colspan="5" class="text-center">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
