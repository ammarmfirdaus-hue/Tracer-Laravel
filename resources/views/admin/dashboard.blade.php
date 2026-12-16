@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row stats-container">
        <div class="col-lg mb-4 card-stat">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Bekerja</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jumlah_bekerja }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-briefcase fa-2x text-gray-500"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg mb-4 card-stat">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Kuliah</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jumlah_kuliah }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-university fa-2x text-gray-500"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg mb-4 card-stat">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Wirausaha</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jumlah_wirausaha }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-store fa-2x text-gray-500"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg mb-4 card-stat">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Program Magang</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jumlah_magang }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-building fa-2x text-gray-500"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg mb-4 card-stat">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Belum Bekerja/Kuliah</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jumlah_belum }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-clock fa-2x text-gray-500"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Ringkasan Sinkronisasi Alumni Aktif --}}
    <div class="card shadow-sm border-0 mb-4" style="background: #f8f9fc;">
        <div class="card-body py-3 d-flex flex-wrap justify-content-between align-items-center">
            <div class="d-flex flex-wrap align-items-center" style="gap: 1.5rem;">
                <div>
                    <small class="text-muted text-uppercase font-weight-bold d-block">Total Alumni Aktif</small>
                    <span class="h5 font-weight-bold text-dark mb-0">{{ $total_alumni_aktif }}</span>
                </div>
                <div>
                    <small class="text-success text-uppercase font-weight-bold d-block">Sudah Mengisi</small>
                    <span class="h5 font-weight-bold text-success mb-0">{{ $total_sudah_mengisi }}</span>
                </div>
                <div>
                    <small class="text-danger text-uppercase font-weight-bold d-block">Belum Mengisi</small>
                    <span class="h5 font-weight-bold text-danger mb-0">{{ $total_belum_mengisi }}</span>
                </div>
                <div>
                    <small class="text-info text-uppercase font-weight-bold d-block">Aktivitas Paralel</small>
                    <span class="h5 font-weight-bold text-info mb-0">{{ $total_aktivitas_ganda }}</span>
                </div>
            </div>
            <small class="text-muted mt-2 mt-lg-0">
                <i class="fas fa-info-circle text-primary mr-1"></i>
                Dihitung per akun alumni aktif (1 alumni yang menjalani &gt;1 aktivitas paralel dihitung di tiap jalurnya).
            </small>
        </div>
    </div>

    <div class="row align-items-stretch">
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Angkatan</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="position: relative; height: 100%;">
                        <canvas id="myAreaChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Alumni</h6>
                </div>
                <div class="card-body d-flex flex-column justify-content-center">
                    <div class="chart-pie pt-4 pb-2 d-flex justify-content-center align-items-center" style="max-height: 250px;">
                        <canvas id="myPieChart"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        <span class="mr-2"><i class="fas fa-circle text-primary"></i> Bekerja</span>
                        <span class="mr-2"><i class="fas fa-circle text-success"></i> Kuliah</span>
                        <span class="mr-2"><i class="fas fa-circle text-info"></i> Wirausaha</span>
                        <span class="mr-2"><i class="fas fa-circle text-warning"></i> Magang</span>
                        <span class="mr-2"><i class="fas fa-circle text-danger"></i> Belum bekerja/kuliah</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg">
            <div class="card">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pemilihan Jurusan</h6>
                </div>
                <div class="card-body">
                    @foreach($jurusan_summary as $row)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <div>{{ $row->nama_jurusan }}</div>
                                <div>{{ $row->jumlah }}</div>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ min((int)$row->jumlah, 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg">
            <div class="card mb-4" style="height: 100%;">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Persentase Gender Alumni</h6>
                </div>
                <div class="card-body">
                    <canvas id="genderChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/vendor/chart.js/Chart.min.js') }}"></script>
<script>
    window.pieData = [
        {{ $jumlah_bekerja }},
        {{ $jumlah_kuliah }},
        {{ $jumlah_wirausaha }},
        {{ $jumlah_magang }},
        {{ $jumlah_belum }}
    ];
</script>
<script src="{{ asset('assets/js/demo/chart-pie-demo.js') }}" data-pjax-reexec></script>
<script>
    window.onPageReady(function() {
        const areaEl = document.getElementById('myAreaChart');
        if (areaEl) {
            new Chart(areaEl.getContext('2d'), {
                type: 'line',
                data: {
                    labels: @json($angkatan_chart->pluck('tahun_masuk')),
                    datasets: [{
                        label: 'Jumlah Alumni',
                        data: @json($angkatan_chart->pluck('jumlah')->map(fn($v) => (int)$v)),
                        borderColor: 'rgba(78, 115, 223, 1)',
                        backgroundColor: 'rgba(78, 115, 223, 0.05)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { title: { display: true, text: 'Angkatan' } },
                        y: { title: { display: true, text: 'Jumlah Alumni' }, beginAtZero: true }
                    }
                }
            });
        }

        const genderEl = document.getElementById('genderChart');
        if (genderEl) {
            const initGenderChart = function() {
                if (genderEl.dataset.chartRendered) return;
                genderEl.dataset.chartRendered = '1';
                new Chart(genderEl, {
                    type: 'pie',
                    data: {
                        labels: @json($gender_labels),
                        datasets: [{
                            data: @json($gender_data),
                            backgroundColor: ['#36A2EB', '#ff0000ff'],
                            hoverOffset: 6
                        }]
                    }
                });
            };

            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver(function(entries) {
                    if (entries.some(function(entry) { return entry.isIntersecting; })) {
                        initGenderChart();
                        observer.disconnect();
                    }
                }, { rootMargin: '120px 0px' });
                observer.observe(genderEl);
            } else {
                initGenderChart();
            }
        }
    });
</script>
@endpush
