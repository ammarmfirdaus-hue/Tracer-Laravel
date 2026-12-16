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

        {{-- Panduan 3 Langkah Mudah --}}
        <div class="mt-4">
            <h6 class="font-weight-bold text-secondary mb-3">
                <i class="fas fa-route mr-2 text-primary"></i> 3 Langkah Mudah Mengisi Tracer Study
            </h6>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-primary rounded-circle p-2 mr-2" style="background: linear-gradient(180deg, #4e73df 0%, #224abe 100%);">
                                    <i class="fas fa-user-check"></i>
                                </span>
                                <h6 class="font-weight-bold text-dark mb-0">1. Lengkapi Data Diri</h6>
                            </div>
                            <p class="small text-muted mb-0">Verifikasi jurusan, angkatan, NISN, dan nomor HP aktif Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-success rounded-circle p-2 mr-2">
                                    <i class="fas fa-briefcase"></i>
                                </span>
                                <h6 class="font-weight-bold text-dark mb-0">2. Pilih Status Saat Ini</h6>
                            </div>
                            <p class="small text-muted mb-0">Pilih jalur Bekerja, Kuliah, Wirausaha, Magang LN, atau Belum ada kegiatan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-info rounded-circle p-2 mr-2">
                                    <i class="fas fa-comment-dots"></i>
                                </span>
                                <h6 class="font-weight-bold text-dark mb-0">3. Evaluasi &amp; Masukan</h6>
                            </div>
                            <p class="small text-muted mb-0">Bagikan masukan kurikulum &amp; kesesuaian jurusan hanya dalam ± 2 menit.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        @php
            $statusTheme = match($activeKuesioner->status) {
                'bekerja' => ['border' => 'border-left-primary', 'badge' => 'badge-primary', 'icon' => 'fa-building', 'label' => 'Bekerja'],
                'kuliah' => ['border' => 'border-left-success', 'badge' => 'badge-success', 'icon' => 'fa-university', 'label' => 'Kuliah'],
                'wirausaha' => ['border' => 'border-left-info', 'badge' => 'badge-info', 'icon' => 'fa-store', 'label' => 'Wirausaha'],
                'magang' => ['border' => 'border-left-warning', 'badge' => 'badge-warning', 'icon' => 'fa-user-tie', 'label' => 'Magang / LN'],
                default => ['border' => 'border-left-danger', 'badge' => 'badge-danger', 'icon' => 'fa-clock', 'label' => 'Belum Bekerja/Kuliah'],
            };
            $mainDetail = $activeKuesioner->bekerja?->perusahaan?->nama_perusahaan
                ?? $activeKuesioner->kuliah?->kampus
                ?? $activeKuesioner->wirausaha?->jenis_usaha
                ?? $activeKuesioner->magang?->tempatMagang?->nama_tempat
                ?? $activeKuesioner->belum?->aktivitas_saat_ini
                ?? '-';
            $subDetail = $activeKuesioner->bekerja?->jabatan
                ?? $activeKuesioner->kuliah?->prodi
                ?? $activeKuesioner->wirausaha?->lokasi_usaha
                ?? $activeKuesioner->magang?->lokasi_magang
                ?? $activeKuesioner->belum?->rencana_ke_depan
                ?? '';
        @endphp

        {{-- 1. Career Snapshot Card --}}
        <div class="card shadow-sm {{ $statusTheme['border'] }} border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas {{ $statusTheme['icon'] }} mr-2"></i> Kuesioner Aktif Anda
                </h6>
                <div class="mt-2 mt-md-0">
                    <a href="{{ route('alumni.kuesioner.edit', $activeKuesioner->id_kuesioner) }}" class="btn btn-warning btn-sm mr-1">
                        <i class="fas fa-edit mr-1"></i> Edit Data
                    </a>
                    <a href="{{ route('alumni.kuesioner') }}" class="btn btn-primary btn-sm mr-1" style="background: linear-gradient(180deg, #4e73df 0%, #224abe 100%); border: none;">
                        <i class="fas fa-plus mr-1"></i> Tambah Status Baru
                    </a>
                    <a href="{{ route('alumni.profile.detail') }}" class="btn btn-info btn-sm">
                        <i class="fas fa-user mr-1"></i> Profil
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3 mb-2">
                        <small class="text-muted d-block">Status Aktivitas</small>
                        <span class="badge {{ $statusTheme['badge'] }} px-3 py-2">{{ $statusTheme['label'] }}</span>
                    </div>
                    <div class="col-md-5 mb-2">
                        <small class="text-muted d-block">Instansi / Aktivitas Utama</small>
                        <strong class="text-dark">{{ $mainDetail }}</strong>
                        @if($subDetail)
                            <div class="small text-muted">{{ $subDetail }}</div>
                        @endif
                    </div>
                    <div class="col-md-2 mb-2">
                        <small class="text-muted d-block">Kesesuaian Jurusan</small>
                        <span class="badge badge-info px-2 py-1">{{ $activeKuesioner->kesesuaian_jurusan }}/5</span>
                    </div>
                    <div class="col-md-2 mb-2">
                        <small class="text-muted d-block">Diperbarui</small>
                        <span class="small font-weight-bold text-dark">
                            {{ $activeKuesioner->created_at ? \Carbon\Carbon::parse($activeKuesioner->created_at)->format('d M Y') : '-' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- 2. Insight Angkatan & Jurusan Sendiri --}}
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-chart-bar mr-2"></i> Insight Angkatan &amp; Jurusan Anda
                        </h6>
                    </div>
                    <div class="card-body">
                        @if($profile?->angkatan && $cohortStats['angkatan_total'] > 0)
                            <div class="small text-muted mb-3">
                                Sebaran alumni <strong>Angkatan {{ $profile->angkatan->nomor_angkatan }}</strong> ({{ $cohortStats['angkatan_total'] }} respon):
                            </div>
                            @php
                                $totalC = max($cohortStats['angkatan_total'], 1);
                                $cohortBars = [
                                    ['label' => 'Bekerja', 'val' => $cohortStats['bekerja'], 'color' => 'bg-primary'],
                                    ['label' => 'Kuliah', 'val' => $cohortStats['kuliah'], 'color' => 'bg-success'],
                                    ['label' => 'Wirausaha', 'val' => $cohortStats['wirausaha'], 'color' => 'bg-info'],
                                    ['label' => 'Magang / LN', 'val' => $cohortStats['magang'], 'color' => 'bg-warning'],
                                    ['label' => 'Belum Bekerja/Kuliah', 'val' => $cohortStats['belum'], 'color' => 'bg-danger'],
                                ];
                            @endphp
                            @foreach($cohortBars as $bar)
                                @php $pct = (int) round(($bar['val'] / $totalC) * 100); @endphp
                                <div class="mb-2">
                                    <div class="d-flex justify-content-between small">
                                        <span>{{ $bar['label'] }}</span>
                                        <span class="font-weight-bold">{{ $bar['val'] }} ({{ $pct }}%)</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar {{ $bar['color'] }}" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="small text-muted mb-3">Lengkapi data angkatan di Profil untuk melihat sebaran alumni seangkatan Anda.</p>
                        @endif

                        @if($profile?->jurusan && $cohortStats['avg_kesesuaian'] !== null)
                            <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                                <span class="small text-muted">Rata-rata kesesuaian jurusan <strong>{{ $profile->jurusan->inisial }}</strong></span>
                                <span class="badge badge-primary px-3 py-1">{{ $cohortStats['avg_kesesuaian'] }} / 5</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 3. Mini Timeline Perjalanan Alumni + 7. Kelengkapan Profil --}}
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-history mr-2"></i> Riwayat Perjalanan Anda
                        </h6>
                        <a href="{{ route('alumni.profile.detail') }}" class="small font-weight-bold">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        @foreach($kuesioners->take(3) as $item)
                            @php
                                $itemTitle = $item->bekerja?->perusahaan?->nama_perusahaan
                                    ?? $item->kuliah?->kampus
                                    ?? $item->wirausaha?->jenis_usaha
                                    ?? $item->magang?->tempatMagang?->nama_tempat
                                    ?? $item->belum?->aktivitas_saat_ini
                                    ?? '-';
                            @endphp
                            <div class="pl-3 mb-3" style="border-left: 3px solid #4e73df;">
                                <div class="d-flex justify-content-between">
                                    <strong class="small text-dark">{{ ucfirst($item->status) }} — {{ $itemTitle }}</strong>
                                    <span class="badge {{ $item->status_display === 'Aktif' ? 'badge-success' : 'badge-secondary' }}">{{ $item->status_display }}</span>
                                </div>
                                <small class="text-muted">{{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d M Y') : '-' }}</small>
                            </div>
                        @endforeach

                        <div class="mt-3 pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center small mb-1">
                                <span class="font-weight-bold text-dark">Kelengkapan Profil</span>
                                <span class="font-weight-bold text-primary">{{ $profileCompletion }}%</span>
                            </div>
                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar bg-primary" style="width: {{ $profileCompletion }}%"></div>
                            </div>
                            @if($profileCompletion < 100)
                                <a href="{{ route('alumni.profile.edit') }}" class="small text-primary font-weight-bold">Lengkapi profil Anda →</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- 4. Direktori Sebaran Industri & Kampus Populer (Agregat) --}}
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-network-wired mr-2"></i> Sebaran Industri &amp; Kampus Populer
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <div class="small font-weight-bold text-dark mb-2">Top Perusahaan</div>
                                @forelse($topPerusahaan as $tp)
                                    <div class="d-flex justify-content-between small py-1 border-bottom">
                                        <span class="text-truncate mr-2">{{ $tp->nama_perusahaan }}</span>
                                        <span class="badge badge-light border">{{ $tp->total }}</span>
                                    </div>
                                @empty
                                    <small class="text-muted">Belum ada data.</small>
                                @endforelse
                            </div>
                            <div class="col-sm-6">
                                <div class="small font-weight-bold text-dark mb-2">Top Kampus</div>
                                @forelse($topKampus as $tk)
                                    <div class="d-flex justify-content-between small py-1 border-bottom">
                                        <span class="text-truncate mr-2">{{ $tk->kampus }}</span>
                                        <span class="badge badge-light border">{{ $tk->total }}</span>
                                    </div>
                                @empty
                                    <small class="text-muted">Belum ada data.</small>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 6. Kartu Apresiasi & Status Masukan --}}
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-comment-alt mr-2"></i> Masukan Anda untuk Sekolah
                        </h6>
                        <span class="badge badge-success">Tercatat</span>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-between">
                        <blockquote class="blockquote mb-3 p-3 rounded bg-light" style="font-size: 0.92rem;">
                            <p class="mb-0 text-dark">“{{ $activeKuesioner->feedback ?: 'Terima kasih atas partisipasi Anda.' }}”</p>
                        </blockquote>
                        <small class="text-muted">
                            <i class="fas fa-check-circle text-success mr-1"></i>
                            Masukan Anda telah tercatat untuk evaluasi kurikulum SMK Mitra Industri MM2100.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Partisipasi Alumni --}}
    <div class="card shadow-sm border-0 mt-1" style="background: #f4f7ff;">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between py-3">
            <div class="d-flex align-items-center">
                <span class="badge badge-primary p-2 mr-3" style="background: linear-gradient(180deg, #4e73df 0%, #224abe 100%);">
                    <i class="fas fa-users fa-lg"></i>
                </span>
                <div>
                    <div class="font-weight-bold text-dark">Partisipasi Alumni SMK Mitra Industri MM2100</div>
                    <small class="text-muted">Kontribusi Anda membantu sekolah menyusun kurikulum yang lebih relevan dengan dunia industri.</small>
                </div>
            </div>
            <div class="mt-2 mt-md-0 text-right">
                <span class="h4 font-weight-bold text-primary mb-0">{{ $totalPartisipan ?? 0 }}</span>
                <small class="text-muted d-block">Alumni telah berpartisipasi</small>
            </div>
        </div>
    </div>
</div>
@endsection

@if($activeKuesioner && $needsPeriodicUpdate)
    @push('scripts')
        <script>
            window.onPageReady(function() {
                var showReminder = function() {
                    Swal.fire({
                        icon: 'info',
                        title: 'Pembaruan Data Kuesioner',
                        html: 'Data kuesioner terakhir Anda tercatat pada <strong>{{ \Carbon\Carbon::parse($activeKuesioner->created_at)->translatedFormat("d M Y") }}</strong>. Ada perubahan pekerjaan atau studi saat ini?',
                        showCancelButton: true,
                        confirmButtonText: 'Tambah Status Terbaru',
                        cancelButtonText: 'Nanti Saja',
                        confirmButtonColor: '#4e73df',
                        cancelButtonColor: '#858796',
                        reverseButtons: true
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            var targetUrl = @json(route('alumni.kuesioner'));
                            if (window.pjaxNavigate) {
                                window.pjaxNavigate(targetUrl, true);
                            } else {
                                window.location.href = targetUrl;
                            }
                        }
                    });
                };

                if (window.__flashSwalPromise && typeof window.__flashSwalPromise.then === 'function') {
                    var p = window.__flashSwalPromise;
                    window.__flashSwalPromise = null;
                    p.then(showReminder);
                } else {
                    showReminder();
                }
            });
        </script>
    @endpush
@endif
