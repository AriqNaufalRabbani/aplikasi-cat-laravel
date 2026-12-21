<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Aplikasi CAT') — Perumda Tirta Benteng Kota Tangerang</title>
    <link rel="icon" href="{{ asset('images/logo.jpg') }}" type="image/jpeg">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sora:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 & Bootstrap 5 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">

    <!-- SIKAT / CAT Theme -->
    <link rel="stylesheet" href="{{ asset('css/template/style.css') }}">

    <style>
        .cat-panel {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, .04);
            overflow: hidden;
            margin-bottom: 20px;
        }
        .cat-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid #e2e8f0;
            background: linear-gradient(90deg, #eff6ff 0%, #ffffff 100%);
            flex-wrap: wrap;
            gap: 10px;
        }
        .cat-panel-title {
            font-family: "Sora", sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
        }
        .cat-panel-title i { color: #2563eb; }
        .cat-panel-body { padding: 20px; }
        .cat-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .cat-page-title-wrap { display: flex; align-items: center; gap: 12px; }
        .cat-page-icon {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 18px;
            box-shadow: 0 4px 14px rgba(37, 99, 235, .28);
        }
        .cat-page-title {
            font-family: "Sora", sans-serif;
            font-size: 20px; font-weight: 700; color: #0f172a; margin: 0;
        }
        .cat-page-subtitle { font-size: 13px; color: #64748b; margin: 2px 0 0; }
        .badge-soft-blue { background: #dbeafe; color: #1d4ed8; }
        .badge-soft-green { background: #dcfce7; color: #15803d; }
        .badge-soft-red { background: #fee2e2; color: #b91c1c; }
        .badge-soft-amber { background: #fef3c7; color: #b45309; }
        .badge-soft-purple { background: #f3e8ff; color: #7e22ce; }
        .badge-soft-cyan { background: #cffafe; color: #0e7490; }
        .badge-soft-brown { background: #ffedd5; color: #9a3412; }
        .logout-btn-nav {
            background: none; border: none; width: 100%; text-align: left; cursor: pointer;
        }
    </style>

    @stack('styles')
</head>
<body>
@php($authUser = auth()->user())
<div class="sikat-root" id="sikatRoot">
    <div class="sikat-overlay" id="sikatOverlay"></div>

    <!-- TOPBAR -->
    <header class="sikat-topbar">
        <div class="sikat-topbar-left">
            <a class="sikat-brand" href="{{ route('dashboard') }}">
                <div class="sikat-brand-icon" style="overflow:hidden;padding:0;background:#fff;">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Logo" style="width:100%;height:100%;object-fit:cover;">
                </div>
                <div class="sikat-brand-text">
                    <strong>CAT PDAM</strong>
                    <span>Tirta Benteng Tangerang</span>
                </div>
            </a>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;width:100%;">
            <button class="sikat-toggle-btn" id="sikatToggleBtn" type="button" title="Toggle Sidebar">
                <i class="fa-solid fa-bars-staggered"></i>
            </button>

            <div class="sikat-topbar-right">
                <div class="d-none d-md-flex align-items-center gap-2 me-2">
                    <span class="badge rounded-pill {{ $authUser->isAdmin() ? 'badge-soft-purple' : 'badge-soft-blue' }} px-3 py-2">
                        <i class="fa-solid {{ $authUser->isAdmin() ? 'fa-shield-halved' : 'fa-user-graduate' }} me-1"></i>
                        {{ $authUser->role }}
                    </span>
                </div>

                <div class="dropdown">
                    <button class="sikat-topbar-user border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="sikat-topbar-avatar">
                            <img src="{{ asset('images/user.png') }}" width="20" height="20" alt="user">
                        </div>
                        <span class="sikat-topbar-uname">{{ $authUser->fullname }}</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold small">{{ $authUser->fullname }}</div>
                            <div class="text-muted" style="font-size:11px;">{{ $authUser->email }}</div>
                        </li>
                        <li>
                            <a class="dropdown-item small py-2" href="{{ route('dashboard') }}">
                                <i class="fa-solid fa-house me-2 text-primary"></i> Beranda
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item small py-2 text-danger">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <!-- SIDEBAR -->
    <aside class="sikat-sidebar" id="sikatSidebar" aria-label="Menu Navigasi">
        <nav class="sikat-sidebar-nav">
            <div class="sikat-nav-section">
                <span class="sikat-nav-label">Menu Utama</span>
                <a class="sikat-nav-item {{ request()->routeIs('dashboard') ? 'sikat-active' : '' }}"
                   href="{{ route('dashboard') }}" data-tooltip="Beranda">
                    <i class="sikat-nav-icon fa-solid fa-house"></i>
                    <span class="sikat-nav-text">Beranda</span>
                </a>

                @if($authUser->isPeserta())
                    <a class="sikat-nav-item {{ request()->routeIs('exam.history') ? 'sikat-active' : '' }}"
                       href="{{ route('exam.history') }}" data-tooltip="Riwayat Ujian">
                        <i class="sikat-nav-icon fa-solid fa-clock-rotate-left"></i>
                        <span class="sikat-nav-text">Riwayat Ujian</span>
                    </a>
                    <a class="sikat-nav-item {{ request()->routeIs('certificates.*') ? 'sikat-active' : '' }}"
                       href="{{ route('certificates.index') }}" data-tooltip="Sertifikat">
                        <i class="sikat-nav-icon fa-solid fa-award"></i>
                        <span class="sikat-nav-text">Sertifikat</span>
                    </a>
                @endif
            </div>

            @if($authUser->isAdmin())
                <div class="sikat-nav-divider"></div>
                <div class="sikat-nav-section">
                    <span class="sikat-nav-label">Master Data</span>
                    <a class="sikat-nav-item {{ request()->routeIs('admin.modules.*') ? 'sikat-active' : '' }}"
                       href="{{ route('admin.modules.index') }}" data-tooltip="Master Modul & Soal">
                        <i class="sikat-nav-icon fa-solid fa-layer-group"></i>
                        <span class="sikat-nav-text">Master Modul &amp; Soal</span>
                    </a>
                    <a class="sikat-nav-item {{ request()->routeIs('admin.categories.*') ? 'sikat-active' : '' }}"
                       href="{{ route('admin.categories.index') }}" data-tooltip="Master Kategori">
                        <i class="sikat-nav-icon fa-solid fa-tags"></i>
                        <span class="sikat-nav-text">Master Kategori</span>
                    </a>
                    <a class="sikat-nav-item {{ request()->routeIs('admin.users.*') ? 'sikat-active' : '' }}"
                       href="{{ route('admin.users.index') }}" data-tooltip="Manajemen Peserta">
                        <i class="sikat-nav-icon fa-solid fa-users-gear"></i>
                        <span class="sikat-nav-text">Manajemen User</span>
                    </a>
                </div>

                <div class="sikat-nav-divider"></div>
                <div class="sikat-nav-section">
                    <span class="sikat-nav-label">Laporan &amp; Evaluasi</span>
                    <a class="sikat-nav-item {{ request()->routeIs('admin.results.*') ? 'sikat-active' : '' }}"
                       href="{{ route('admin.results.index') }}" data-tooltip="Rekap Hasil Ujian">
                        <i class="sikat-nav-icon fa-solid fa-chart-column"></i>
                        <span class="sikat-nav-text">Rekap Hasil Ujian</span>
                    </a>
                </div>
            @endif

            <div class="sikat-nav-divider"></div>
            <div class="sikat-nav-section">
                <span class="sikat-nav-label">Akun</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sikat-nav-item logout-btn-nav" data-tooltip="Keluar">
                        <i class="sikat-nav-icon fa-solid fa-right-from-bracket text-danger"></i>
                        <span class="sikat-nav-text text-danger">Keluar</span>
                    </button>
                </form>
            </div>
        </nav>

        <div class="sikat-sidebar-footer">
            <div class="sikat-sidebar-user" data-tooltip="{{ $authUser->fullname }}">
                <div class="sikat-avatar-sm">
                    <img src="{{ asset('images/user.png') }}" width="20" height="20" alt="user">
                </div>
                <div class="sikat-sidebar-user-info">
                    <div class="sikat-user-name">{{ $authUser->fullname }}</div>
                    <div class="sikat-user-role">{{ $authUser->role }}</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="sikat-main">
        <div class="sikat-content">
            @yield('content')
        </div>
    </main>
</div>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    (function () {
        const root = document.getElementById('sikatRoot');
        const sidebar = document.getElementById('sikatSidebar');
        const overlay = document.getElementById('sikatOverlay');
        const toggle = document.getElementById('sikatToggleBtn');
        const isMobile = () => window.innerWidth <= 900;

        toggle?.addEventListener('click', () => {
            if (isMobile()) {
                const isOpen = sidebar.classList.toggle('sikat-open');
                overlay.classList.toggle('sikat-visible', isOpen);
                document.body.style.overflow = isOpen ? 'hidden' : '';
            } else {
                root.classList.toggle('sikat-collapsed');
            }
        });

        overlay?.addEventListener('click', () => {
            sidebar.classList.remove('sikat-open');
            overlay.classList.remove('sikat-visible');
            document.body.style.overflow = '';
        });

        @if(session('success'))
        Swal.fire({
            toast: true, position: 'top-end', icon: 'success',
            title: @json(session('success')), showConfirmButton: false, timer: 3000, timerProgressBar: true
        });
        @endif

        @if(session('error'))
        Swal.fire({
            toast: true, position: 'top-end', icon: 'error',
            title: @json(session('error')), showConfirmButton: false, timer: 4000, timerProgressBar: true
        });
        @endif
    })();
</script>

@stack('scripts')
</body>
</html>
