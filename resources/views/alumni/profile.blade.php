@extends('layouts.app')

@section('content')
@php
    $formatTanggal = function (?string $tanggal): string {
        if (empty($tanggal)) {
            return 'N/A';
        }
        try {
            return \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y');
        } catch (\Throwable) {
            return $tanggal;
        }
    };
@endphp

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h4 class="font-weight-bold text-primary mb-1">{{ $profile?->login?->nama ?? auth()->user()->nama }}</h4>
                <p class="text-muted mb-0">
                    {{ $profile?->jurusan?->nama_jurusan ?? 'Belum memilih jurusan' }}
                    @if($profile?->angkatan)
                        | Angkatan {{ $profile->angkatan->nomor_angkatan }} ({{ $profile->angkatan->tahun_masuk }} - {{ $profile->angkatan->tahun_lulus }})
                    @endif
                </p>
                <div class="mt-2">
                    @forelse($status_list as $st)
                        <span class="badge badge-success px-3 py-1 mr-1">{{ $st }}</span>
                    @empty
                        <span class="badge badge-secondary px-3 py-1">Belum Mengisi Kuesioner</span>
                    @endforelse
                </div>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('alumni.profile.edit') }}" class="btn btn-primary btn-sm mr-2">
                    <i class="fas fa-user-edit mr-1"></i> Edit Profil
                </a>
                <a href="{{ route('alumni.kuesioner') }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-plus mr-1"></i> Isi Kuesioner
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white font-weight-bold text-primary">
                    <i class="fas fa-id-card mr-2"></i> Informasi Pribadi
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm mb-0">
                        <tr><th width="40%">Email</th><td>{{ $profile?->login?->email ?? auth()->user()->email }}</td></tr>
                        <tr><th>Gender</th><td>{{ $profile?->gender === 'L' ? 'Laki-laki' : ($profile?->gender === 'P' ? 'Perempuan' : '-') }}</td></tr>
                        <tr><th>NISN</th><td>{{ $profile?->nisn ?? '-' }}</td></tr>
                        <tr><th>No. HP</th><td>{{ $profile?->no_hp ?? '-' }}</td></tr>
                        <tr><th>Jurusan</th><td>{{ $profile?->jurusan?->nama_jurusan ?? '-' }}</td></tr>
                        <tr><th>Angkatan</th><td>{{ $profile?->angkatan ? 'Angkatan '.$profile->angkatan->nomor_angkatan : '-' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white font-weight-bold text-primary">
                    <i class="fas fa-briefcase mr-2"></i> Status Aktivitas Aktif
                </div>
                <div class="card-body">
                    @if($bekerja_terbaru)
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="font-weight-bold text-dark mb-1">Bekerja - {{ $bekerja_terbaru->nama_perusahaan ?? '-' }}</h6>
                                <a href="{{ route('alumni.kuesioner.edit', $id_kuesioner_bekerja_terbaru) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            </div>
                            <p class="mb-1 small text-muted">Jabatan: {{ $bekerja_terbaru->jabatan ?? '-' }} | Status: {{ $bekerja_terbaru->status_pekerjaan ?? '-' }}</p>
                            <p class="mb-0 small text-muted">Pendapatan: Rp {{ number_format((float) ($bekerja_terbaru->pendapatan ?? 0), 0, ',', '.') }}</p>
                        </div>
                    @endif

                    @if($kuliah)
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="font-weight-bold text-dark mb-1">Kuliah - {{ $kuliah->kampus }}</h6>
                                <a href="{{ route('alumni.kuesioner.edit', $id_kuesioner_kuliah) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            </div>
                            <p class="mb-1 small text-muted">Prodi: {{ $kuliah->prodi }} | IPK: {{ $kuliah->ipk }}</p>
                            <p class="mb-0 small text-muted">Masuk: {{ $formatTanggal($kuliah->tanggal_masuk) }}</p>
                        </div>
                    @endif

                    @if($wirausaha)
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="font-weight-bold text-dark mb-1">Wirausaha - {{ $wirausaha->jenis_usaha }}</h6>
                                <a href="{{ route('alumni.kuesioner.edit', $id_kuesioner_wirausaha) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            </div>
                            <p class="mb-0 small text-muted">Lokasi: {{ $wirausaha->lokasi_usaha }} | Lama: {{ $wirausaha->lama_usaha }}</p>
                        </div>
                    @endif

                    @if($magang)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="font-weight-bold text-dark mb-1">Magang - {{ $magang->nama_tempat ?? '-' }}</h6>
                                <a href="{{ route('alumni.kuesioner.edit', $id_kuesioner_magang) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            </div>
                            <p class="mb-0 small text-muted">Durasi: {{ $magang->durasi_magang }} bulan | Lokasi: {{ $magang->lokasi_magang }}</p>
                        </div>
                    @endif

                    @if(!$bekerja_terbaru && !$kuliah && !$wirausaha && !$magang)
                        <p class="text-muted mb-0">Belum ada data aktivitas aktif. Silakan isi kuesioner terlebih dahulu.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if(!empty($pengalaman_kerja))
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white font-weight-bold text-primary">
                <i class="fas fa-history mr-2"></i> Riwayat Aktivitas Sebelumnya
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-enhanced" width="100%">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>Detail</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengalaman_kerja as $item)
                                <tr>
                                    <td><span class="badge badge-info">{{ $item->status_type ?? '-' }}</span></td>
                                    <td>
                                        {{ $item->nama_perusahaan ?? $item->kampus ?? $item->jenis_usaha ?? $item->nama_tempat ?? '-' }}
                                    </td>
                                    <td>{{ $item->status_display ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('alumni.kuesioner.edit', $item->id_kuesioner) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
