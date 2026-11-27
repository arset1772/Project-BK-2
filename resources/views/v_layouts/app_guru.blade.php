<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul ?? 'Dashboard Guru BK' }} - Project-BK</title>
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bk-primary: #0f766e;
            --bk-primary-dark: #115e59;
            --bk-sidebar: #0f172a;
            --bk-bg: #f8fafc;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bk-bg);
            color: #1e293b;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background-color: var(--bk-sidebar);
            min-height: 100vh;
            color: #94a3b8;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }
        .sidebar .brand {
            padding: 1.5rem 1.25rem;
            color: #ffffff;
            font-weight: 800;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .sidebar .brand-icon {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
        }
        .sidebar-menu {
            padding: 1rem 0.75rem;
            list-style: none;
            margin: 0;
        }
        .sidebar-menu .nav-item {
            margin-bottom: 4px;
        }
        .sidebar-menu .nav-link {
            color: #94a3b8;
            font-weight: 500;
            padding: 0.65rem 1rem;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s;
            text-decoration: none;
        }
        .sidebar-menu .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.06);
        }
        .sidebar-menu .nav-link.active {
            color: #ffffff;
            background-color: #0284c7;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3);
            font-weight: 600;
        }
        .main-wrapper {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .top-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }
        .content-area {
            padding: 1.75rem;
            flex-grow: 1;
        }
        .card-custom {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        }
        .avatar-guru {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: #e0f2fe;
            color: #0369a1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .btn-teal {
            background-color: var(--bk-primary);
            color: #ffffff;
            font-weight: 600;
            border: none;
            border-radius: 8px;
        }
        .btn-teal:hover {
            background-color: var(--bk-primary-dark);
            color: #ffffff;
        }
        @media (max-width: 991.98px) {
            .sidebar { margin-left: -250px; }
            .sidebar.show { margin-left: 0; }
            .main-wrapper { margin-left: 0; }
        }
    </style>
</head>
<body>

    <!-- Sidebar Guru BK -->
    <aside class="sidebar" id="sidebarMenu">
        <div class="brand">
            <div class="brand-icon"><i class="bi bi-shield-lock-fill"></i></div>
            <span>Project-BK</span>
        </div>
        <ul class="sidebar-menu">
            <li class="nav-item">
                <a href="{{ route('backend.beranda') }}" class="nav-link {{ request()->routeIs('backend.beranda') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 fs-5"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('backend.laporan-kasus.index') }}" class="nav-link {{ request()->routeIs('backend.laporan-kasus.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill fs-5"></i>
                    <span>Laporan Siswa</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('backend.jadwal.index') }}" class="nav-link {{ request()->routeIs('backend.jadwal.*') || request()->routeIs('backend.logbook.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-range-fill fs-5"></i>
                    <span>Jadwal Guru</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('backend.hasil-tes.index') }}" class="nav-link {{ request()->routeIs('backend.hasil-tes.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-fill fs-5"></i>
                    <span>Hasil Tes</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('backend.siswa.index') }}" class="nav-link {{ request()->routeIs('backend.siswa.*') ? 'active' : '' }}">
                    <i class="bi bi-person-lines-fill fs-5"></i>
                    <span>Data Siswa</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('backend.soal.index') }}" class="nav-link {{ request()->routeIs('backend.soal.*') ? 'active' : '' }}">
                    <i class="bi bi-card-checklist fs-5"></i>
                    <span>Bank Soal</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('backend.laporan.index') }}" class="nav-link {{ request()->routeIs('backend.laporan.index') ? 'active' : '' }}">
                    <i class="bi bi-printer-fill fs-5"></i>
                    <span>Rekap Laporan</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <div class="main-wrapper">
        <header class="top-navbar">
            <button class="btn btn-light d-lg-none" type="button" onclick="document.getElementById('sidebarMenu').classList.toggle('show')">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div class="d-none d-md-flex align-items-center text-muted small">
                <i class="bi bi-shield-check text-primary me-1 fs-6"></i> Panel Pengelolaan Bimbingan Konseling Sekolah
            </div>

            <div class="d-flex align-items-center gap-3 ms-auto">
                <div class="dropdown">
                    <div class="d-flex align-items-center gap-2" role="button" data-bs-toggle="dropdown">
                        <div class="avatar-guru">
                            <i class="bi bi-person-badge-fill"></i>
                        </div>
                        <div class="d-none d-sm-block text-start">
                            <span class="d-block fw-bold text-dark small">{{ Auth::guard('guru_bk')->user()->nama }}</span>
                            <small class="text-muted" style="font-size: 0.75rem;">Username: {{ Auth::guard('guru_bk')->user()->username }}</small>
                        </div>
                        <i class="bi bi-chevron-down text-muted small ms-1"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                        <li>
                            <form action="{{ route('guru.logout') }}" method="POST" class="p-1">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger rounded-2">
                                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="content-area">
            @yield('content')
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            timer: 3000,
            showConfirmButton: false
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: "{{ session('error') }}"
        });
    </script>
    @endif

    <script>
        // Konfirmasi Hapus Data dengan SweetAlert2 (.show_confirm)
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.show_confirm');
            if (btn) {
                e.preventDefault();
                const form = btn.closest('form');
                const itemName = btn.getAttribute('data-konf-delete') || 'data ini';

                Swal.fire({
                    title: 'Apakah Anda Yakin?',
                    text: 'Ingin menghapus ' + itemName + '? Data tidak dapat dipulihkan!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: '<i class="bi bi-trash"></i> Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
