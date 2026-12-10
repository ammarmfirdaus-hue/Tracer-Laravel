@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="font-weight-bold text-secondary mb-3">
        <i class="fas fa-cubes mr-2 text-primary"></i> Dashboard Alumni
    </h4>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h6 class="font-weight-bold text-dark mb-3">Informasi</h6>
            <ul class="mb-0 text-muted pl-3">
                <li class="mb-2">
                    Halaman Dashboard menampilkan Data Kuesioner Anda saat ini
                    <span class="badge badge-success px-2 py-1">Aktif</span>
                </li>
                <li class="mb-2">
                    Klik menu <span class="badge badge-primary px-2 py-1" style="background: linear-gradient(180deg, #4e73df 0%, #224abe 100%);">Isi Kuesioner</span> untuk menambahkan data terbaru
                </li>
                <li>
                    Klik menu <strong>Profil</strong> untuk melihat informasi profil dan riwayat pengisian kuesioner
                </li>
            </ul>
        </div>
    </div>

    @if(!$hasKuesioner)
        <div class="card shadow-sm border-left-primary border-0">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center py-4">
                <div>
                    <h5 class="font-weight-bold text-primary mb-1">Anda belum mengisi kuesioner</h5>
                    <p class="text-muted mb-0">Silakan isi kuesioner pertama Anda melalui tombol di samping ini.</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="{{ route('alumni.kuesioner') }}" class="btn btn-primary shadow-sm px-4" style="background: linear-gradient(180deg, #4e73df 0%, #224abe 100%); border: none;">
                        <i class="fas fa-edit mr-1"></i> Isi Kuesioner Pertama Anda
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="card shadow-sm border-left-success border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-check-circle text-success mr-2"></i> Kuesioner Aktif Anda
                </h6>
                <div>
                    <a href="{{ route('alumni.kuesioner.edit', $activeKuesioner->id_kuesioner) }}" class="btn btn-warning btn-sm mr-1">
                        <i class="fas fa-edit mr-1"></i> Edit Kuesioner
                    </a>
                    <a href="{{ route('alumni.profile.detail') }}" class="btn btn-info btn-sm">
                        <i class="fas fa-user mr-1"></i> Lihat Profil
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <small class="text-muted d-block">Status Aktivitas</small>
                        <span class="badge badge-primary px-3 py-1">{{ ucfirst($activeKuesioner->status) }}</span>
                    </div>
                    <div class="col-md-4 mb-2">
                        <small class="text-muted d-block">Detail Utama</small>
                        <strong>
                            {{ $activeKuesioner->bekerja?->perusahaan?->nama_perusahaan
                                ?? $activeKuesioner->kuliah?->kampus
                                ?? $activeKuesioner->wirausaha?->jenis_usaha
                                ?? $activeKuesioner->magang?->tempatMagang?->nama_tempat
                                ?? $activeKuesioner->belum?->aktivitas_saat_ini
                                ?? '-' }}
                        </strong>
                    </div>
                    <div class="col-md-4 mb-2">
                        <small class="text-muted d-block">Kesesuaian Jurusan</small>
                        <span class="badge badge-info px-2 py-1">{{ $activeKuesioner->kesesuaian_jurusan }}/5</span>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
