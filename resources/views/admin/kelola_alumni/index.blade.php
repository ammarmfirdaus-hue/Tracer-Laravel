@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- Tabel Alumni Belum Aktif (Menunggu Persetujuan) --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-users mr-2"></i> Kelola Data Alumni
                <span class="badge badge-secondary ml-1">Belum Aktif</span>
                @if(($duplicate_nisns ?? collect())->isNotEmpty())
                    <span class="badge badge-danger ml-1" title="Terdapat data lama dengan NISN ganda">
                        <i class="fas fa-exclamation-triangle mr-1"></i> {{ $duplicate_nisns->count() }} NISN Duplikat
                    </span>
                @endif
            </h5>
            <div class="mt-2 mt-md-0">
                <a href="{{ route('admin.laporan.export.excel') }}" class="btn btn-success btn-sm mr-1">
                    <i class="fas fa-file-excel mr-1"></i> Export Excel
                </a>
                <a href="{{ route('admin.laporan.export.pdf') }}" target="_blank" class="btn btn-danger btn-sm">
                    <i class="fas fa-file-pdf mr-1"></i> Export PDF
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-enhanced init-datatable" width="100%">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA</th>
                            <th>NISN</th>
                            <th>JURUSAN</th>
                            <th>ANGKATAN</th>
                            <th>GENDER</th>
                            <th>NO HP</th>
                            <th>STATUS AKUN</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alumni_pending as $i => $row)
                            @php
                                $normNisn = \App\Models\Profile::normalizeNisn($row->nisn);
                                $isDupNisn = $normNisn !== '' && ($duplicate_nisns[$normNisn] ?? 0) > 1;
                            @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td class="font-weight-bold">{{ $row->nama }}</td>
                                <td>
                                    <span class="{{ $isDupNisn ? 'text-danger font-weight-bold' : '' }}">{{ $row->nisn ?? '-' }}</span>
                                    @if($isDupNisn)
                                        <span class="badge badge-danger ml-1">Duplikat</span>
                                    @endif
                                </td>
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
                                <td><i class="fab fa-whatsapp text-success mr-1"></i> {{ $row->no_hp ?? '-' }}</td>
                                <td><span class="badge badge-warning px-2 py-1">Menunggu ACC</span></td>
                                <td>
                                    <div class="btn-group-actions">
                                        <form method="POST" action="{{ route('admin.alumni.approve', $row->id_profile) }}" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm shadow-sm" title="Setujui / Aktifkan Akun">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <a href="{{ route('admin.alumni.edit', $row->id_profile) }}" class="btn btn-warning btn-sm shadow-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.alumni.reset-password', $row->id_profile) }}" style="display:inline;" data-confirm="Reset password alumni ini ke password acak sementara?" data-confirm-title="Reset Password?" data-confirm-icon="question" data-confirm-text="Ya, Reset" data-confirm-color="#36b9cc">
                                            @csrf
                                            <button type="submit" class="btn btn-info btn-sm shadow-sm" title="Reset Password">
                                                <i class="fas fa-key"></i>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.alumni.destroy', $row->id_profile) }}" style="display:inline;" data-confirm="Hapus data alumni ini?" data-confirm-title="Hapus Alumni?" data-confirm-text="Ya, Hapus">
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

    {{-- Tabel Alumni Aktif --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-users mr-2"></i> Kelola Data Alumni
                <span class="badge badge-success ml-1">Aktif</span>
            </h5>
            <div class="mt-2 mt-md-0">
                <a href="{{ route('admin.laporan.export.excel') }}" class="btn btn-success btn-sm mr-1">
                    <i class="fas fa-file-excel mr-1"></i> Export Excel
                </a>
                <a href="{{ route('admin.laporan.export.pdf') }}" target="_blank" class="btn btn-danger btn-sm">
                    <i class="fas fa-file-pdf mr-1"></i> Export PDF
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-enhanced init-datatable" width="100%">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA</th>
                            <th>NISN</th>
                            <th>JURUSAN</th>
                            <th>ANGKATAN</th>
                            <th>GENDER</th>
                            <th>NO HP</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alumni_active as $i => $row)
                            @php
                                $normNisn = \App\Models\Profile::normalizeNisn($row->nisn);
                                $isDupNisn = $normNisn !== '' && ($duplicate_nisns[$normNisn] ?? 0) > 1;
                            @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td class="font-weight-bold">{{ $row->nama }}</td>
                                <td>
                                    <span class="{{ $isDupNisn ? 'text-danger font-weight-bold' : '' }}">{{ $row->nisn ?? '-' }}</span>
                                    @if($isDupNisn)
                                        <span class="badge badge-danger ml-1">Duplikat</span>
                                    @endif
                                </td>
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
                                <td><i class="fab fa-whatsapp text-success mr-1"></i> {{ $row->no_hp ?? '-' }}</td>
                                <td>
                                    <div class="btn-group-actions">
                                        <a href="{{ route('admin.alumni.edit', $row->id_profile) }}" class="btn btn-warning btn-sm shadow-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.alumni.reset-password', $row->id_profile) }}" style="display:inline;" data-confirm="Reset password alumni ini ke password acak sementara?" data-confirm-title="Reset Password?" data-confirm-icon="question" data-confirm-text="Ya, Reset" data-confirm-color="#36b9cc">
                                            @csrf
                                            <button type="submit" class="btn btn-info btn-sm shadow-sm" title="Reset Password">
                                                <i class="fas fa-key"></i>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.alumni.deactivate', $row->id_profile) }}" style="display:inline;" data-confirm="Nonaktifkan akun alumni ini?" data-confirm-title="Nonaktifkan Akun?" data-confirm-text="Ya, Nonaktifkan" data-confirm-color="#858796">
                                            @csrf
                                            <button type="submit" class="btn btn-secondary btn-sm shadow-sm" title="Nonaktifkan Akun">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.alumni.destroy', $row->id_profile) }}" style="display:inline;" data-confirm="Hapus data alumni ini?" data-confirm-title="Hapus Alumni?" data-confirm-text="Ya, Hapus">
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
