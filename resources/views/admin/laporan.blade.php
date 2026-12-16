@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <h4 class="font-weight-bold text-primary mb-0">
            <i class="fas fa-file-alt mr-2"></i> Laporan Tracer Study
        </h4>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('admin.laporan.export.excel', ['angkatan' => $selected_angkatan, 'jurusan' => $selected_jurusan, 'status' => $selected_status, 'status_display' => $selected_status_display]) }}" class="btn btn-success btn-sm mr-1">
                <i class="fas fa-file-excel mr-1"></i> Export Excel
            </a>
            <a href="{{ route('admin.laporan.export.pdf', ['angkatan' => $selected_angkatan, 'jurusan' => $selected_jurusan, 'status' => $selected_status, 'status_display' => $selected_status_display]) }}" target="_blank" class="btn btn-danger btn-sm">
                <i class="fas fa-file-pdf mr-1"></i> Export PDF
            </a>
        </div>
    </div>

    {{-- Filter Laporan --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-primary text-white py-2 font-weight-bold">
            <i class="fas fa-filter mr-1"></i> Filter Laporan
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.laporan') }}">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="small font-weight-bold">Angkatan</label>
                        <select name="angkatan" class="form-control">
                            <option value="">-- Semua Angkatan --</option>
                            @foreach($angkatan_list as $a)
                                <option value="{{ $a->id_angkatan }}" {{ (string) $selected_angkatan === (string) $a->id_angkatan ? 'selected' : '' }}>
                                    Angkatan {{ $a->nomor_angkatan }} ({{ $a->tahun_masuk }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="small font-weight-bold">Jurusan</label>
                        <select name="jurusan" class="form-control">
                            <option value="">-- Semua Jurusan --</option>
                            @foreach($jurusan_list as $j)
                                <option value="{{ $j->id_jurusan }}" {{ (string) $selected_jurusan === (string) $j->id_jurusan ? 'selected' : '' }}>
                                    {{ $j->nama_jurusan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="small font-weight-bold">Status Saat Ini</label>
                        <select name="status" class="form-control">
                            <option value="">-- Semua Status --</option>
                            @foreach(['bekerja' => 'Bekerja', 'kuliah' => 'Kuliah', 'wirausaha' => 'Wirausaha', 'magang' => 'Bekerja LN / Magang', 'belum' => 'Belum Bekerja/Kuliah', 'belum_mengisi' => 'Belum Mengisi Kuesioner'] as $val => $lbl)
                                <option value="{{ $val }}" {{ $selected_status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="small font-weight-bold">Mode Data Kuesioner</label>
                        <select name="status_display" class="form-control">
                            <option value="Aktif" {{ ($selected_status_display ?? 'Aktif') === 'Aktif' ? 'selected' : '' }}>Aktif (Per Akun Alumni)</option>
                            <option value="Nonaktif" {{ $selected_status_display === 'Nonaktif' ? 'selected' : '' }}>Riwayat (Nonaktif)</option>
                            <option value="semua" {{ $selected_status_display === 'semua' ? 'selected' : '' }}>Semua Riwayat Submit</option>
                        </select>
                    </div>
                </div>
                <div class="text-right">
                    <a href="{{ route('admin.laporan') }}" class="btn btn-light btn-sm mr-1">Reset</a>
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="fas fa-search mr-1"></i> Tampilkan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- 6 Kartu Statistik --}}
    <div class="row mb-3">
        <div class="col-md-2 mb-2"><div class="card border-left-dark shadow-sm p-3 h-100"><small class="text-muted font-weight-bold">TOTAL ALUMNI AKTIF</small><h4 class="font-weight-bold mb-0">{{ $total_alumni }}</h4></div></div>
        <div class="col-md-2 mb-2"><div class="card border-left-primary shadow-sm p-3 h-100"><small class="text-primary font-weight-bold">BEKERJA</small><h4 class="font-weight-bold mb-0">{{ $status_count['bekerja'] }}</h4></div></div>
        <div class="col-md-2 mb-2"><div class="card border-left-success shadow-sm p-3 h-100"><small class="text-success font-weight-bold">KULIAH</small><h4 class="font-weight-bold mb-0">{{ $status_count['kuliah'] }}</h4></div></div>
        <div class="col-md-2 mb-2"><div class="card border-left-info shadow-sm p-3 h-100"><small class="text-info font-weight-bold">WIRAUSAHA</small><h4 class="font-weight-bold mb-0">{{ $status_count['wirausaha'] }}</h4></div></div>
        <div class="col-md-2 mb-2"><div class="card border-left-warning shadow-sm p-3 h-100"><small class="text-warning font-weight-bold">BEKERJA LN/MAGANG</small><h4 class="font-weight-bold mb-0">{{ $status_count['magang'] }}</h4></div></div>
        <div class="col-md-2 mb-2"><div class="card border-left-danger shadow-sm p-3 h-100"><small class="text-danger font-weight-bold">BELUM</small><h4 class="font-weight-bold mb-0">{{ $status_count['belum'] }}</h4></div></div>
    </div>

    <div class="card shadow-sm border-0 mb-4" style="background: #f8f9fc;">
        <div class="card-body py-2 px-3 d-flex flex-wrap justify-content-between align-items-center small">
            <div>
                <span class="mr-3"><strong>Sudah Mengisi:</strong> <span class="text-success font-weight-bold">{{ $total_sudah_mengisi }}</span> alumni</span>
                <span class="mr-3"><strong>Belum Mengisi:</strong> <span class="text-danger font-weight-bold">{{ $total_belum_mengisi }}</span> alumni</span>
                <span><strong>Aktivitas Paralel:</strong> <span class="text-info font-weight-bold">{{ $total_aktivitas_ganda }}</span> alumni</span>
            </div>
            <span class="text-muted mt-1 mt-md-0">
                Export Excel/PDF menampilkan 1 baris per akun alumni aktif (status paralel digabung).
            </span>
        </div>
    </div>

    {{-- 4 Donut Charts Kesesuaian Jurusan --}}
    <div class="row mb-4">
        @foreach(['bekerja' => 'Bekerja', 'kuliah' => 'Kuliah', 'wirausaha' => 'Wirausaha', 'magang' => 'Bekerja LN/Magang'] as $key => $title)
            @php $sum = array_sum($kesesuaian_charts[$key] ?? []); @endphp
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white font-weight-bold text-primary py-2">
                        <i class="fas fa-chart-pie mr-1"></i> {{ $title }}
                    </div>
                    <div class="card-body d-flex flex-column justify-content-between">
                        @if($sum > 0)
                            <div style="height: 170px;" class="d-flex justify-content-center align-items-center">
                                <canvas id="chart_kesesuaian_{{ $key }}"></canvas>
                            </div>
                        @else
                            <div class="text-center text-muted py-5">Tidak ada data</div>
                        @endif
                        <div class="mt-3 small text-muted" style="font-size: 11px;">
                            <div>1 Sangat Tidak Sesuai &nbsp; 2 Tidak Sesuai</div>
                            <div>3 Cukup &nbsp; 4 Sesuai &nbsp; 5 Sangat Sesuai</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- 4 Detail Tabs --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <ul class="nav nav-tabs card-header-tabs" id="laporanTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active font-weight-bold" data-toggle="tab" href="#tab-bekerja">
                        <i class="fas fa-briefcase mr-1"></i> Bekerja ({{ $detail_bekerja->count() }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold" data-toggle="tab" href="#tab-kuliah">
                        <i class="fas fa-university mr-1"></i> Kuliah ({{ $detail_kuliah->count() }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold" data-toggle="tab" href="#tab-wirausaha">
                        <i class="fas fa-store mr-1"></i> Wirausaha ({{ $detail_wirausaha->count() }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold" data-toggle="tab" href="#tab-magang">
                        <i class="fas fa-building mr-1"></i> Bekerja LN/Magang ({{ $detail_magang->count() }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold" data-toggle="tab" href="#tab-belum">
                        <i class="fas fa-clock mr-1"></i> Belum Bekerja/Kuliah ({{ $detail_belum->count() }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold text-danger" data-toggle="tab" href="#tab-belum-mengisi">
                        <i class="fas fa-user-times mr-1"></i> Belum Mengisi ({{ $detail_belum_mengisi->count() }})
                    </a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="tab-bekerja">
                    <div class="table-responsive">
                        <table class="table table-enhanced init-datatable" width="100%">
                            <thead><tr><th>No</th><th>Nama</th><th>Jurusan (Asal)</th><th>Tahun Lulus</th><th>Perusahaan</th><th>Jabatan</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach($detail_bekerja as $i => $r)
                                    <tr><td>{{ $i + 1 }}</td><td class="font-weight-bold">{{ $r->nama }}</td><td>{{ $r->nama_jurusan ?? '-' }}</td><td>{{ $r->tahun_lulus ?? '-' }}</td><td>{{ $r->nama_perusahaan ?? '-' }}@if(!empty($r->kategori_perusahaan)) <small class="text-muted">({{ $r->kategori_perusahaan }})</small>@endif</td><td>{{ $r->jabatan ?? '-' }}</td><td>{{ $r->status_pekerjaan ?? '-' }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab-kuliah">
                    <div class="table-responsive">
                        <table class="table table-enhanced init-datatable" width="100%">
                            <thead><tr><th>No</th><th>Nama</th><th>Jurusan (Asal)</th><th>Tahun Lulus</th><th>Kampus</th><th>Fakultas</th><th>Program Studi</th><th>Alamat Kampus</th></tr></thead>
                            <tbody>
                                @foreach($detail_kuliah as $i => $r)
                                    <tr><td>{{ $i + 1 }}</td><td class="font-weight-bold">{{ $r->nama }}</td><td>{{ $r->nama_jurusan ?? '-' }}</td><td>{{ $r->tahun_lulus ?? '-' }}</td><td>{{ $r->kampus ?? '-' }}</td><td>{{ $r->fakultas ?? '-' }}</td><td>{{ $r->prodi ?? '-' }}</td><td>{{ $r->alamat_kampus ?? '-' }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab-wirausaha">
                    <div class="table-responsive">
                        <table class="table table-enhanced init-datatable" width="100%">
                            <thead><tr><th>No</th><th>Nama</th><th>Jurusan (Asal)</th><th>Tahun Lulus</th><th>Jenis Usaha</th><th>Lokasi</th><th>Lama Usaha</th></tr></thead>
                            <tbody>
                                @foreach($detail_wirausaha as $i => $r)
                                    <tr><td>{{ $i + 1 }}</td><td class="font-weight-bold">{{ $r->nama }}</td><td>{{ $r->nama_jurusan ?? '-' }}</td><td>{{ $r->tahun_lulus ?? '-' }}</td><td>{{ $r->jenis_usaha ?? '-' }}</td><td>{{ $r->lokasi_usaha ?? '-' }}</td><td>{{ $r->lama_usaha ?? '-' }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab-magang">
                    <div class="table-responsive">
                        <table class="table table-enhanced init-datatable" width="100%">
                            <thead><tr><th>No</th><th>Nama</th><th>Jurusan (Asal)</th><th>Tahun Lulus</th><th>Tempat Magang</th><th>Lokasi</th><th>Durasi (Bulan)</th></tr></thead>
                            <tbody>
                                @foreach($detail_magang as $i => $r)
                                    <tr><td>{{ $i + 1 }}</td><td class="font-weight-bold">{{ $r->nama }}</td><td>{{ $r->nama_jurusan ?? '-' }}</td><td>{{ $r->tahun_lulus ?? '-' }}</td><td>{{ $r->nama_tempat ?? '-' }}</td><td>{{ $r->lokasi_magang ?? '-' }}</td><td>{{ $r->durasi_magang ?? '-' }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab-belum">
                    <div class="table-responsive">
                        <table class="table table-enhanced init-datatable" width="100%">
                            <thead><tr><th>No</th><th>Nama</th><th>Jurusan (Asal)</th><th>Tahun Lulus</th><th>Aktivitas Saat Ini</th><th>Rencana Ke Depan</th><th>No. HP</th></tr></thead>
                            <tbody>
                                @foreach($detail_belum as $i => $r)
                                    <tr><td>{{ $i + 1 }}</td><td class="font-weight-bold">{{ $r->nama }}</td><td>{{ $r->nama_jurusan ?? '-' }}</td><td>{{ $r->tahun_lulus ?? '-' }}</td><td>{{ $r->aktivitas_saat_ini ?? '-' }}</td><td>{{ $r->rencana_ke_depan ?? '-' }}</td><td>{{ $r->no_hp ?? '-' }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab-belum-mengisi">
                    <div class="table-responsive">
                        <table class="table table-enhanced init-datatable" width="100%">
                            <thead><tr><th>No</th><th>Nama</th><th>NISN</th><th>Jurusan</th><th>Angkatan</th><th>No. HP</th></tr></thead>
                            <tbody>
                                @foreach($detail_belum_mengisi as $i => $r)
                                    <tr><td>{{ $i + 1 }}</td><td class="font-weight-bold">{{ $r->nama }}</td><td>{{ $r->nisn ?? '-' }}</td><td>{{ $r->nama_jurusan ?? '-' }}</td><td>{{ $r->nomor_angkatan ? 'Angkatan '.$r->nomor_angkatan : '-' }}</td><td>{{ $r->no_hp ?? '-' }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/vendor/chart.js/Chart.min.js') }}"></script>
<script>
    window.onPageReady(function() {
        const charts = @json($kesesuaian_charts);
        const colors = ['#e74a3b', '#f6c23e', '#36b9cc', '#1cc88a', '#4e73df'];
        const renderDoughnut = function(canvas, data) {
            if (canvas.dataset.chartRendered) return;
            canvas.dataset.chartRendered = '1';
            new Chart(canvas, {
                type: 'doughnut',
                data: {
                    labels: ['1', '2', '3', '4', '5'],
                    datasets: [{
                        data: data,
                        backgroundColor: colors,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: { display: false }
                }
            });
        };

        Object.keys(charts).forEach(function(key) {
            const canvas = document.getElementById('chart_kesesuaian_' + key);
            if (!canvas) return;
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver(function(entries) {
                    if (entries.some(function(entry) { return entry.isIntersecting; })) {
                        renderDoughnut(canvas, charts[key]);
                        observer.disconnect();
                    }
                }, { rootMargin: '120px 0px' });
                observer.observe(canvas);
            } else {
                renderDoughnut(canvas, charts[key]);
            }
        });
    });
</script>
@endpush
