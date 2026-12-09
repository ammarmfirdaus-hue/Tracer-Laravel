@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-industry mr-2"></i> Daftar Perusahaan
            </h5>
            <div class="mt-2 mt-md-0">
                <a href="{{ route('admin.perusahaan.import') }}" class="btn btn-success btn-sm shadow-sm mr-1">
                    <i class="fas fa-file-excel mr-1"></i> Import Excel/CSV
                </a>
                <a href="{{ route('admin.perusahaan.create') }}" class="btn btn-primary btn-sm shadow-sm">
                    <i class="fas fa-plus mr-1"></i> Tambah Perusahaan
                </a>
            </div>
        </div>
        <div class="card-body">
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

            <div class="table-responsive">
                <table class="table table-enhanced init-datatable" width="100%">
                    <thead>
                        <tr>
                            <th width="8%">NO</th>
                            <th>NAMA PERUSAHAAN</th>
                            <th>ALAMAT</th>
                            <th>KATEGORI</th>
                            <th width="15%">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($perusahaan as $i => $row)
                            @php
                                $katBadge = match($row->kategori_perusahaan) {
                                    'Indonesia' => 'badge-success',
                                    'Jepang' => 'badge-danger',
                                    'China' => 'badge-warning',
                                    default => 'badge-info',
                                };
                            @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td class="font-weight-bold text-dark">{{ $row->nama_perusahaan }}</td>
                                <td><i class="fas fa-map-marker-alt text-primary mr-1"></i> {{ $row->alamat_perusahaan }}</td>
                                <td><span class="badge {{ $katBadge }} px-3 py-1">{{ $row->kategori_perusahaan }}</span></td>
                                <td>
                                    <div class="btn-group-actions">
                                        <a href="{{ route('admin.perusahaan.edit', $row->id_perusahaan) }}" class="btn btn-warning btn-sm shadow-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.perusahaan.destroy', $row->id_perusahaan) }}" style="display:inline;" onsubmit="return confirm('Hapus perusahaan ini?')">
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
