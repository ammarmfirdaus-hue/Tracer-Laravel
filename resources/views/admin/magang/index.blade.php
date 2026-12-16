@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-building mr-2"></i> Daftar Perusahaan Luar Negeri
            </h5>
            <a href="{{ route('admin.magang.create') }}" class="btn btn-primary btn-sm shadow-sm">
                <i class="fas fa-plus mr-1"></i> Tambah Tempat
            </a>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <a href="{{ route('admin.laporan.export.excel') }}" class="btn btn-success btn-sm mr-1">
                    <i class="fas fa-file-excel mr-1"></i> Export Excel
                </a>
                <a href="{{ route('admin.laporan.export.pdf') }}" target="_blank" class="btn btn-danger btn-sm">
                    <i class="fas fa-file-pdf mr-1"></i> Export PDF
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-enhanced init-datatable" width="100%">
                    <thead>
                        <tr>
                            <th width="8%">NO</th>
                            <th>NAMA TEMPAT</th>
                            <th>LOKASI</th>
                            <th width="15%">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tempat_magang as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td class="font-weight-bold text-dark">{{ $row->nama_tempat }}</td>
                                <td><i class="fas fa-map-marker-alt text-danger mr-1"></i> {{ $row->lokasi }}</td>
                                <td>
                                    <div class="btn-group-actions">
                                        <a href="{{ route('admin.magang.edit', $row->id_tempat_magang) }}" class="btn btn-warning btn-sm shadow-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.magang.destroy', $row->id_tempat_magang) }}" style="display:inline;" data-confirm="Hapus tempat magang ini?" data-confirm-title="Hapus Tempat Magang?" data-confirm-text="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm shadow-sm" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
