<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Tracer Study | SMK MI MM2100')</title>

    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="{{ asset('assets/css/custom-responsive.css') }}" rel="stylesheet">

    <style>
        .select2-container--default .select2-selection--single {
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            height: 38px;
            padding: 0.375rem 0.75rem;
            background-color: #f8f9fa;
            font-size: 0.95rem;
        }
        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default .select2-selection--single:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #495057;
            padding-left: 0;
            line-height: 1.25;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
            right: 3px;
        }
        .select2-dropdown {
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            background-color: #fff;
        }
        /* Sidebar Putih Modern (Referensi Tailwindadmin + Biru SMK Mitra Industri) */
        .sidebar-modern {
            background-color: #ffffff !important;
            border-right: 1px solid #e3e6f0;
        }
        .sidebar-modern .sidebar-brand {
            color: #1f2937 !important;
        }
        .sidebar-modern .sidebar-brand-text {
            line-height: 1.15;
        }
        .sidebar-modern .sidebar-brand-icon i {
            color: #224abe;
        }
        .sidebar-modern .sidebar-divider {
            border-top: 1px solid #e3e6f0;
        }
        .sidebar-modern .nav-item .nav-link {
            color: #1f2937 !important;
            width: auto !important;
            margin: 0.2rem 0.75rem;
            padding: 0.65rem 1rem !important;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            position: relative;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .sidebar-modern .nav-item .nav-link i:first-child {
            width: 1.25rem;
            text-align: center;
            margin-right: 0.5rem;
        }
        /* Tampilan rapi saat sidebar di-collapse (desktop toggled / mobile default) */
        @media (min-width: 768px) {
            .sidebar-modern.toggled .nav-item .nav-link {
                flex-direction: column;
                justify-content: center;
                text-align: center;
                margin: 0.25rem 0.45rem;
                padding: 0.6rem 0.25rem !important;
            }
            .sidebar-modern.toggled .nav-item .nav-link i:first-child {
                margin-right: 0;
                margin-bottom: 0.25rem;
                font-size: 1rem;
            }
            .sidebar-modern.toggled .nav-item .nav-link span {
                font-size: 0.68rem;
                line-height: 1.15;
                display: block;
            }
            .sidebar-modern.toggled .nav-item .nav-link .kuesioner-alert-icon {
                position: absolute;
                top: 6px;
                right: 6px;
                margin-left: 0 !important;
                font-size: 0.7rem;
            }
        }
        @media (max-width: 767.98px) {
            .sidebar-modern:not(.toggled) .nav-item .nav-link {
                flex-direction: column;
                justify-content: center;
                text-align: center;
                margin: 0.25rem 0.45rem;
                padding: 0.6rem 0.25rem !important;
            }
            .sidebar-modern:not(.toggled) .nav-item .nav-link i:first-child {
                margin-right: 0;
                margin-bottom: 0.25rem;
                font-size: 1rem;
            }
            .sidebar-modern:not(.toggled) .nav-item .nav-link span {
                font-size: 0.68rem;
                line-height: 1.15;
                display: block;
            }
            .sidebar-modern:not(.toggled) .nav-item .nav-link .kuesioner-alert-icon {
                position: absolute;
                top: 6px;
                right: 6px;
                margin-left: 0 !important;
                font-size: 0.7rem;
            }
        }
        .sidebar-modern .nav-item .nav-link i {
            color: #4b5563 !important;
            transition: color 0.15s ease;
        }
        .sidebar-modern .nav-item:not(.active) .nav-link:hover {
            background-color: #eef2ff !important;
            color: #224abe !important;
        }
        .sidebar-modern .nav-item:not(.active) .nav-link:hover i {
            color: #224abe !important;
        }
        .sidebar-modern .nav-item.active > .nav-link {
            background: linear-gradient(180deg, #4e73df 0%, #224abe 100%) !important;
            color: #ffffff !important;
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(34, 74, 190, 0.28);
        }
        .sidebar-modern .nav-item.active > .nav-link i {
            color: #ffffff !important;
        }
        .sidebar-modern .nav-item.active > .nav-link .kuesioner-alert-icon {
            color: #ffdf6b !important;
        }
        .sidebar-modern #sidebarToggle {
            background-color: #eef2ff !important;
            color: #224abe !important;
        }
        .sidebar-modern #sidebarToggle::after {
            color: #224abe !important;
        }
        /* Pastikan sticky header bekerja meski SB Admin 2 memakai overflow-x: hidden */
        body, #wrapper, #wrapper #content-wrapper {
            overflow-x: clip !important;
        }
        .topbar.sticky-top {
            position: sticky !important;
            top: 0;
            z-index: 1020;
        }
        @media (min-width: 768px) {
            .sidebar-modern {
                position: sticky;
                top: 0;
                height: 100vh;
                overflow-y: auto;
            }
        }
    </style>
    @stack('styles')
</head>
<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav sidebar sidebar-light sidebar-modern accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('landing') }}">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Tracer<br>Study</div>
            </a>

            @php
                $role = auth()->user()?->role;
                $alumniHasKuesioner = $role === 'alumni'
                    ? \App\Models\Kuesioner::whereHas('profile', fn ($q) => $q->where('id_login', auth()->id()))->exists()
                    : false;
            @endphp

            <hr class="sidebar-divider mt-0 mb-2">

            @if($role === 'alumni')
                <li class="nav-item {{ request()->routeIs('alumni.dashboard') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('alumni.dashboard') }}">
                        <i class="fas fa-fw fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('alumni.profile*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('alumni.profile.detail') }}">
                        <i class="fas fa-fw fa-user"></i>
                        <span>Profil</span>
                    </a>
                </li>
                @if(! $alumniHasKuesioner)
                    <li class="nav-item {{ request()->routeIs('alumni.kuesioner*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('alumni.kuesioner') }}">
                            <i class="fas fa-fw fa-edit"></i>
                            <span>Isi Kuesioner</span>
                            <i class="fas fa-exclamation-circle text-danger ml-auto kuesioner-alert-icon" style="color: #e74a3b !important;" title="Belum mengisi kuesioner"></i>
                        </a>
                    </li>
                @endif
            @elseif(in_array($role, ['admin', 'kepsek'], true))
                <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-fw fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.alumni*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.alumni.index') }}">
                        <i class="fas fa-fw fa-users"></i>
                        <span>Data Alumni</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.kuesioner*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.kuesioner.index') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>Kelola Data Kuesioner</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.jurusan*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.jurusan.index') }}">
                        <i class="fas fa-fw fa-cubes"></i>
                        <span>Kelola Jurusan</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.angkatan*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.angkatan.index') }}">
                        <i class="fas fa-fw fa-tags"></i>
                        <span>Kelola Angkatan</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.magang*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.magang.index') }}">
                        <i class="fas fa-fw fa-pen"></i>
                        <span>Kelola Perusahaan LN</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.perusahaan*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.perusahaan.index') }}">
                        <i class="fas fa-fw fa-industry"></i>
                        <span>Kelola Perusahaan</span>
                    </a>
                </li>
                <hr class="sidebar-divider d-none d-md-block">
                <li class="nav-item {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.laporan') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>Laporan</span>
                    </a>
                </li>
            @endif

            <hr class="sidebar-divider d-none d-md-block">
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 sticky-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <ul class="navbar-nav ml-auto">
                        <div class="topbar-divider d-none d-sm-block"></div>
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ auth()->user()?->nama }}</span>
                                <img class="img-profile rounded-circle" src="{{ asset('assets/img/undraw_profile.svg') }}">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                @if($role === 'alumni')
                                    <a class="dropdown-item" href="{{ route('alumni.profile.detail') }}">
                                        <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Profile
                                    </a>
                                    <div class="dropdown-divider"></div>
                                @endif
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>

                @yield('content')
            </div>

            <footer class="sticky-footer bg-white mt-4">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Tracer Study 2026</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">Yakin untuk Keluar?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Klik Logout untuk keluar dari Sistem.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-primary">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/chart.js/Chart.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <script>
        $(document).ready(function() {
            if ($.fn.DataTable) {
                $('.init-datatable').DataTable({
                    language: {
                        lengthMenu: "Tampilkan _MENU_ data",
                        zeroRecords: "Data tidak ditemukan",
                        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                        infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                        infoFiltered: "(disaring dari _MAX_ total data)",
                        search: "Cari:",
                        paginate: {
                            first: "Pertama",
                            last: "Terakhir",
                            next: "Berikutnya",
                            previous: "Sebelumnya"
                        }
                    }
                });
            }
        });
    </script>

    @if(session('success') || session('kuesioner_sukses'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success') ?? session('kuesioner_sukses')),
                showConfirmButton: false,
                timer: 2000
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: @json(session('error')),
                showConfirmButton: true
            });
        </script>
    @endif

    @stack('scripts')
</body>
</html>
