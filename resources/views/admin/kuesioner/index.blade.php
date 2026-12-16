@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-folder-open mr-2"></i> Kelola Kuesioner Alumni
            </h5>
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
                            <th>NO</th>
                            <th>NAMA</th>
                            <th>JURUSAN</th>
                            <th>ANGKATAN</th>
                            <th>GENDER</th>
                            <th>AKTIVITAS</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alumni as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td class="font-weight-bold">{{ $row->nama }}</td>
                                <td><span class="badge badge-light border px-2 py-1">{{ $row->inisial ?? $row->nama_jurusan ?? '-' }}</span></td>
                                <td>{{ $row->nomor_angkatan ? 'Angkatan '.$row->nomor_angkatan : '-' }}</td>
                                <td>
                                    @if($row->gender === 'L')
                                        <span class="badge badge-primary px-2 py-1">Laki-laki</span>
                                    @elseif($row->gender === 'P')
                                        <span class="badge badge-info px-2 py-1">Perempuan</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $badgeColors = [
                                            'bekerja' => 'badge-primary',
                                            'kuliah' => 'badge-success',
                                            'wirausaha' => 'badge-info',
                                            'magang' => 'badge-warning',
                                            'belum' => 'badge-danger',
                                        ];
                                        $activeList = $row->active_statuses ?? [];
                                    @endphp
                                    @if(!empty($activeList))
                                        @foreach($activeList as $st)
                                            <span class="badge {{ $badgeColors[$st] ?? 'badge-secondary' }} px-2 py-1 mr-1 mb-1">
                                                {{ \App\Models\Kuesioner::statusLabel($st) }}
                                            </span>
                                        @endforeach
                                    @elseif($row->aktivitas)
                                        <span class="badge badge-secondary px-2 py-1">
                                            {{ \App\Models\Kuesioner::statusLabel($row->aktivitas) }} (Nonaktif)
                                        </span>
                                    @else
                                        <span class="text-muted">Belum Mengisi</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.kuesioner.detail', $row->id_profile) }}" class="btn btn-info btn-sm btn-block shadow-sm">
                                        <i class="fas fa-eye mr-1"></i> Detail
                                    </a>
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
