<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Tracer Study | SMK MI MM2100')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>

    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">
        <style>
            table.init-datatable tbody tr { display: table-row !important; }
        </style>
    </noscript>
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/custom-responsive.css') }}?v={{ filemtime(public_path('assets/css/custom-responsive.css')) }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js" defer></script>

    <style>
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
    <script>
        window.onPageReady = function(fn) {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', fn, { once: true });
            } else {
                fn();
            }
        };
    </script>
    <meta name="pjax-styles-start">
    @stack('styles')
    <meta name="pjax-styles-end">
</head>
<body id="page-top">
    <div id="pjax-progress"></div>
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
                    ? \Illuminate\Support\Facades\DB::table('tb_kuesioner')
                        ->join('tb_profile', 'tb_profile.id_profile', '=', 'tb_kuesioner.id_profile')
                        ->where('tb_profile.id_login', auth()->id())
                        ->exists()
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
                                <form method="POST" action="{{ route('logout') }}" data-confirm="Klik Logout untuk keluar dari Sistem." data-confirm-title="Yakin untuk Keluar?" data-confirm-icon="question" data-confirm-text="Logout" data-confirm-color="#4e73df">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </li>
                    </ul>
                </nav>

                <div id="pjax-skeleton" aria-hidden="true">
                    <div class="row mb-4">
                        <div class="col-md-3 col-6 mb-3"><div class="card border-0 shadow-sm p-3"><div class="skeleton-box mb-2" style="height: 12px; width: 55%;"></div><div class="skeleton-box" style="height: 26px; width: 40%;"></div></div></div>
                        <div class="col-md-3 col-6 mb-3"><div class="card border-0 shadow-sm p-3"><div class="skeleton-box mb-2" style="height: 12px; width: 50%;"></div><div class="skeleton-box" style="height: 26px; width: 35%;"></div></div></div>
                        <div class="col-md-3 col-6 mb-3"><div class="card border-0 shadow-sm p-3"><div class="skeleton-box mb-2" style="height: 12px; width: 60%;"></div><div class="skeleton-box" style="height: 26px; width: 45%;"></div></div></div>
                        <div class="col-md-3 col-6 mb-3"><div class="card border-0 shadow-sm p-3"><div class="skeleton-box mb-2" style="height: 12px; width: 45%;"></div><div class="skeleton-box" style="height: 26px; width: 35%;"></div></div></div>
                    </div>
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <div class="skeleton-box" style="height: 20px; width: 220px;"></div>
                        </div>
                        <div class="card-body">
                            <div class="skeleton-box mb-3" style="height: 36px; width: 100%;"></div>
                            <div class="skeleton-box mb-2" style="height: 22px; width: 100%;"></div>
                            <div class="skeleton-box mb-2" style="height: 22px; width: 96%;"></div>
                            <div class="skeleton-box mb-2" style="height: 22px; width: 98%;"></div>
                            <div class="skeleton-box mb-2" style="height: 22px; width: 92%;"></div>
                            <div class="skeleton-box" style="height: 22px; width: 95%;"></div>
                        </div>
                    </div>
                </div>
                <main id="pjax-container">
                    @yield('content')
                </main>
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

    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

    <script>
        (function() {
            var PREFETCH_TTL_MS = 5000;
            var prefetchCache = new Map();
            var loadedScripts = new Set();
            var activeController = null;
            var progressTimer = null;
            var skeletonTimer = null;

            document.querySelectorAll('script[src]').forEach(function(s) {
                loadedScripts.add(s.src);
            });

            window.initAppDataTables = function(scope) {
                if (!window.jQuery || !$.fn || !$.fn.DataTable) return;
                $(scope || document).find('.init-datatable').each(function() {
                    var $table = $(this);
                    if ($.fn.DataTable.isDataTable(this)) return;
                    var $outerResponsive = $table.parent('.table-responsive');

                    $table.DataTable({
                        autoWidth: false,
                        dom: "<'row align-items-center mb-2'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                             "<'row'<'col-sm-12'<'table-responsive't>>>" +
                             "<'row align-items-center mt-2'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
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

                    if ($outerResponsive.length && $outerResponsive.children('.dataTables_wrapper').length) {
                        $outerResponsive.children('.dataTables_wrapper').unwrap();
                    }
                });
            };

            function isPjaxLink(link) {
                if (!link || !link.href) return false;
                var rawHref = link.getAttribute('href') || '';
                if (!rawHref || rawHref.charAt(0) === '#' || rawHref.indexOf('javascript:') === 0) return false;
                if (link.hasAttribute('download') || link.hasAttribute('data-no-pjax') || link.hasAttribute('data-toggle')) return false;
                if (link.target && link.target !== '_self') return false;

                var url;
                try {
                    url = new URL(link.href, window.location.href);
                } catch (e) {
                    return false;
                }
                if (url.origin !== window.location.origin) return false;
                if (url.pathname.indexOf('/export') !== -1) return false;

                return Boolean(
                    link.closest('.sidebar-modern .nav-item') ||
                    link.closest('.topbar .dropdown-menu') ||
                    link.closest('#pjax-container')
                );
            }

            function fetchHtml(url, signal) {
                var cached = prefetchCache.get(url);
                if (cached && (Date.now() - cached.ts) < PREFETCH_TTL_MS) {
                    prefetchCache.delete(url);
                    return cached.promise;
                }
                return fetch(url, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: signal,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-Pjax': '1'
                    }
                }).then(function(res) {
                    if (!res.ok) {
                        throw new Error('HTTP ' + res.status);
                    }
                    return res.text().then(function(html) {
                        return { html: html, finalUrl: res.url || url };
                    });
                });
            }

            function prefetchUrl(url) {
                if (!url || url === window.location.href) return;
                var existing = prefetchCache.get(url);
                if (existing && (Date.now() - existing.ts) < PREFETCH_TTL_MS) return;

                var promise = fetch(url, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-Pjax': '1'
                    }
                }).then(function(res) {
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    return res.text().then(function(html) {
                        return { html: html, finalUrl: res.url || url };
                    });
                });
                promise.catch(function() { prefetchCache.delete(url); });
                prefetchCache.set(url, { ts: Date.now(), promise: promise });
            }

            function startProgress(container) {
                var bar = document.getElementById('pjax-progress');
                var skeleton = document.getElementById('pjax-skeleton');
                clearTimeout(progressTimer);
                clearTimeout(skeletonTimer);
                progressTimer = setTimeout(function() {
                    if (container) container.classList.add('pjax-loading');
                    if (bar) {
                        bar.classList.add('active');
                        bar.style.width = '68%';
                    }
                }, 70);
                skeletonTimer = setTimeout(function() {
                    if (skeleton && container) {
                        container.classList.add('pjax-skeleton-active');
                        skeleton.classList.add('visible');
                    }
                }, 250);
            }

            function finishProgress(container) {
                var bar = document.getElementById('pjax-progress');
                var skeleton = document.getElementById('pjax-skeleton');
                clearTimeout(progressTimer);
                clearTimeout(skeletonTimer);
                if (skeleton) skeleton.classList.remove('visible');
                if (container) {
                    container.classList.remove('pjax-loading');
                    container.classList.remove('pjax-skeleton-active');
                }
                if (bar) {
                    bar.style.width = '100%';
                    setTimeout(function() {
                        bar.classList.remove('active');
                        bar.style.width = '0';
                    }, 180);
                }
            }

            function syncSidebar(doc, targetUrl) {
                var sidebar = document.getElementById('accordionSidebar');
                var nextSidebar = doc.getElementById('accordionSidebar');
                if (!sidebar) return;

                if (nextSidebar) {
                    var activeHrefs = new Set();
                    nextSidebar.querySelectorAll('.nav-item.active > a.nav-link').forEach(function(a) {
                        activeHrefs.add(new URL(a.href, targetUrl).pathname);
                    });
                    sidebar.querySelectorAll('.nav-item').forEach(function(li) {
                        var link = li.querySelector('a.nav-link');
                        if (!link) return;
                        var path = new URL(link.href, window.location.href).pathname;
                        li.classList.toggle('active', activeHrefs.has(path));
                    });
                }

                if (window.innerWidth < 768 && !sidebar.classList.contains('toggled')) {
                    sidebar.classList.add('toggled');
                }
            }

            function syncHeadStyles(doc) {
                var head = document.head;
                var start = head.querySelector('meta[name="pjax-styles-start"]');
                var end = head.querySelector('meta[name="pjax-styles-end"]');
                var nextStart = doc.head.querySelector('meta[name="pjax-styles-start"]');
                var nextEnd = doc.head.querySelector('meta[name="pjax-styles-end"]');
                if (!start || !end || !nextStart || !nextEnd) return Promise.resolve();

                var node = start.nextSibling;
                while (node && node !== end) {
                    var toRemove = node;
                    node = node.nextSibling;
                    head.removeChild(toRemove);
                }

                var waitPromises = [];
                var cur = nextStart.nextSibling;
                while (cur && cur !== nextEnd) {
                    if (cur.nodeType === 1) {
                        var clone = document.importNode(cur, true);
                        if (clone.tagName === 'LINK' && clone.rel === 'stylesheet') {
                            waitPromises.push(new Promise(function(resolve) {
                                var done = false;
                                var finish = function() { if (!done) { done = true; resolve(); } };
                                clone.addEventListener('load', finish, { once: true });
                                clone.addEventListener('error', finish, { once: true });
                                setTimeout(finish, 1500);
                            }));
                        }
                        head.insertBefore(clone, end);
                    }
                    cur = cur.nextSibling;
                }

                return Promise.all(waitPromises);
            }

            function executePageScripts(doc) {
                var target = document.getElementById('pjax-scripts');
                var nextScripts = doc.getElementById('pjax-scripts');
                if (!target || !nextScripts) return Promise.resolve();

                target.innerHTML = '';
                var scripts = Array.prototype.slice.call(nextScripts.querySelectorAll('script'));

                return scripts.reduce(function(chain, oldScript) {
                    return chain.then(function() {
                        if (oldScript.src) {
                            var resolvedSrc = new URL(oldScript.getAttribute('src'), window.location.href).href;
                            var reexec = oldScript.hasAttribute('data-pjax-reexec');
                            if (loadedScripts.has(resolvedSrc) && !reexec) {
                                return Promise.resolve();
                            }
                            return new Promise(function(resolve) {
                                var s = document.createElement('script');
                                s.src = resolvedSrc;
                                if (reexec) s.setAttribute('data-pjax-reexec', '');
                                s.onload = function() {
                                    loadedScripts.add(resolvedSrc);
                                    resolve();
                                };
                                s.onerror = resolve;
                                target.appendChild(s);
                            });
                        }

                        var inline = document.createElement('script');
                        inline.textContent = oldScript.textContent;
                        target.appendChild(inline);
                        return Promise.resolve();
                    });
                }, Promise.resolve());
            }

            function navigatePjax(url, pushHistory) {
                var container = document.getElementById('pjax-container');
                if (!container) {
                    window.location.href = url;
                    return;
                }

                if (activeController) {
                    activeController.abort();
                }
                activeController = new AbortController();
                startProgress(container);

                fetchHtml(url, activeController.signal)
                    .then(function(res) {
                        var parser = new DOMParser();
                        var doc = parser.parseFromString(res.html, 'text/html');
                        var nextContainer = doc.getElementById('pjax-container');
                        if (!nextContainer) {
                            window.location.href = res.finalUrl || url;
                            return;
                        }

                        return syncHeadStyles(doc).then(function() {
                            document.title = doc.title || document.title;
                            syncSidebar(doc, res.finalUrl || url);

                            container.classList.remove('pjax-enter');
                            container.innerHTML = nextContainer.innerHTML;
                            void container.offsetWidth;
                            container.classList.add('pjax-enter');

                            if (pushHistory) {
                                history.pushState({ pjax: true, url: res.finalUrl || url }, '', res.finalUrl || url);
                                window.scrollTo({ top: 0, behavior: 'auto' });
                            }

                            window.initAppDataTables(container);
                            return executePageScripts(doc);
                        });
                    })
                    .then(function() {
                        finishProgress(container);
                    })
                    .catch(function(err) {
                        if (err && err.name === 'AbortError') return;
                        finishProgress(container);
                        window.location.href = url;
                    });
            }

            window.pjaxNavigate = navigatePjax;

            if (window.history && history.replaceState) {
                history.replaceState({ pjax: true, url: window.location.href }, '', window.location.href);
            }

            document.addEventListener('pointerenter', function(e) {
                var link = e.target && e.target.closest ? e.target.closest('a[href]') : null;
                if (link && isPjaxLink(link)) {
                    prefetchUrl(link.href);
                }
            }, true);

            document.addEventListener('click', function(e) {
                if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                var link = e.target && e.target.closest ? e.target.closest('a[href]') : null;
                if (!link || !isPjaxLink(link)) return;

                e.preventDefault();
                if (link.href === window.location.href) return;

                // Optimistically highlight clicked sidebar link right away
                var sidebarItem = link.closest('.sidebar-modern .nav-item');
                if (sidebarItem) {
                    document.querySelectorAll('#accordionSidebar .nav-item.active').forEach(function(el) {
                        el.classList.remove('active');
                    });
                    sidebarItem.classList.add('active');
                }

                navigatePjax(link.href, true);
            });

            window.addEventListener('popstate', function(e) {
                if (e.state && e.state.pjax) {
                    navigatePjax(window.location.href, false);
                }
            });
        })();

        $(document).ready(function() {
            window.initAppDataTables(document);

            $(document).on('shown.bs.tab', 'a[data-toggle="tab"]', function() {
                if ($.fn.DataTable) {
                    $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
                }
            });

            $(document).on('submit', 'form[data-confirm]', function(e) {
                var form = this;
                if (form.dataset.confirmed === 'true') {
                    return true;
                }
                e.preventDefault();

                Swal.fire({
                    icon: form.getAttribute('data-confirm-icon') || 'warning',
                    title: form.getAttribute('data-confirm-title') || 'Konfirmasi',
                    text: form.getAttribute('data-confirm') || 'Apakah Anda yakin ingin melanjutkan?',
                    showCancelButton: true,
                    confirmButtonText: form.getAttribute('data-confirm-text') || 'Ya, Lanjutkan',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: form.getAttribute('data-confirm-color') || '#e74a3b',
                    cancelButtonColor: '#858796',
                    reverseButtons: true
                }).then(function(result) {
                    if (result.isConfirmed) {
                        form.dataset.confirmed = 'true';
                        form.submit();
                    }
                });
            });
        });
    </script>

    <div id="pjax-scripts">
    @php
        $flashSuccess = session('success') ?? session('kuesioner_sukses');
        $flashImportErrors = session('import_errors');
        $flashError = session('error');
        $validationErrors = $errors->any() ? $errors->all() : [];
        $hasResetPassword = is_string($flashSuccess) && str_contains($flashSuccess, 'direset menjadi:');
    @endphp

    @if(!empty($flashImportErrors))
        <script>
            window.onPageReady(function() {
                var items = @json($flashImportErrors);
                var list = document.createElement('ul');
                list.className = 'text-left mb-0 pl-3';
                list.style.maxHeight = '200px';
                list.style.overflowY = 'auto';
                items.forEach(function(msg) {
                    var li = document.createElement('li');
                    li.textContent = msg;
                    list.appendChild(li);
                });
                var wrapper = document.createElement('div');
                var summary = @json($flashSuccess);
                if (summary) {
                    var p = document.createElement('p');
                    p.className = 'mb-2 font-weight-bold';
                    p.textContent = summary;
                    wrapper.appendChild(p);
                }
                var label = document.createElement('p');
                label.className = 'mb-1 text-left small text-muted';
                label.textContent = 'Beberapa baris dilewati:';
                wrapper.appendChild(label);
                wrapper.appendChild(list);

                window.__flashSwalPromise = Swal.fire({
                    icon: 'warning',
                    title: 'Import Selesai dengan Catatan',
                    html: wrapper,
                    showConfirmButton: true
                });
            });
        </script>
    @elseif($flashSuccess)
        <script>
            window.onPageReady(function() {
                window.__flashSwalPromise = Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: @json($flashSuccess),
                    showConfirmButton: @json($hasResetPassword),
                    timer: @json($hasResetPassword ? null : 2000)
                });
            });
        </script>
    @elseif($flashError)
        <script>
            window.onPageReady(function() {
                window.__flashSwalPromise = Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: @json($flashError),
                    showConfirmButton: true
                });
            });
        </script>
    @elseif(!empty($validationErrors))
        <script>
            window.onPageReady(function() {
                var errors = @json($validationErrors);
                var list = document.createElement('ul');
                list.className = 'text-left mb-0 pl-3';
                list.style.maxHeight = '220px';
                list.style.overflowY = 'auto';
                errors.forEach(function(msg) {
                    var li = document.createElement('li');
                    li.textContent = msg;
                    list.appendChild(li);
                });
                window.__flashSwalPromise = Swal.fire({
                    icon: 'error',
                    title: 'Periksa Input Anda',
                    html: list,
                    showConfirmButton: true
                });
            });
        </script>
    @endif

    @stack('scripts')
    </div>
</body>
</html>
