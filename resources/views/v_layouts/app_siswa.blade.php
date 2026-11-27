<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul ?? 'Dashboard Siswa' }} - Project-BK</title>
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
            --bk-primary-light: #14b8a6;
            --bk-sidebar: #0f172a;
            --bk-bg: #f8fafc;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bk-bg);
            color: #1e293b;
            min-height: 100vh;
        }
        /* Sidebar Styling */
        .sidebar {
            width: 250px;
            background-color: var(--bk-sidebar);
            min-height: 100vh;
            color: #94a3b8;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s;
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
            background: linear-gradient(135deg, #14b8a6 0%, #0f766e 100%);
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
            background-color: var(--bk-primary);
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.3);
            font-weight: 600;
        }
        /* Main Wrapper */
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
            transition: all 0.2s;
        }
        .card-custom:hover {
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.05);
        }
        .btn-teal {
            background-color: var(--bk-primary);
            color: #ffffff;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            padding: 0.55rem 1.25rem;
            transition: all 0.2s;
        }
        .btn-teal:hover {
            background-color: var(--bk-primary-dark);
            color: #ffffff;
        }
        .btn-sos-pulse {
            background: #ef4444;
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 0.4rem 1rem;
            font-weight: 700;
            font-size: 0.85rem;
        }
        .avatar-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: var(--bk-primary);
        }
        @media (max-width: 991.98px) {
            .sidebar { margin-left: -250px; }
            .sidebar.show { margin-left: 0; }
            .main-wrapper { margin-left: 0; }
        }
    </style>
</head>
<body>

    <!-- Sidebar Siswa -->
    <aside class="sidebar" id="sidebarMenu">
        <div class="brand">
            <div class="brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
            <span>Project-BK</span>
        </div>
        <ul class="sidebar-menu">
            <li class="nav-item">
                <a href="{{ route('siswa.beranda') }}" class="nav-link {{ request()->routeIs('siswa.beranda') ? 'active' : '' }}">
                    <i class="bi bi-house-door-fill fs-5"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('siswa.tes-minat.index') }}" class="nav-link {{ request()->routeIs('siswa.tes-minat.*') ? 'active' : '' }}">
                    <i class="bi bi-compass-fill fs-5"></i>
                    <span>Tes Bakat & Minat</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('siswa.laporan.index') }}" class="nav-link {{ request()->routeIs('siswa.laporan.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-fill-exclamation fs-5"></i>
                    <span>Lapor Perundungan</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('siswa.jadwal.index') }}" class="nav-link {{ request()->routeIs('siswa.jadwal.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-check-fill fs-5"></i>
                    <span>Jadwal Konseling</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('siswa.edukasi.index') }}" class="nav-link {{ request()->routeIs('siswa.edukasi.*') ? 'active' : '' }}">
                    <i class="bi bi-book-half fs-5"></i>
                    <span>Tips & Edukasi</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content Area -->
    <div class="main-wrapper">
        <!-- Top Navbar -->
        <header class="top-navbar">
            <button class="btn btn-light d-lg-none" type="button" onclick="document.getElementById('sidebarMenu').classList.toggle('show')">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div class="d-none d-md-flex align-items-center text-muted small">
                <i class="bi bi-shield-check text-success me-1 fs-6"></i> Portal Layanan Bimbingan Konseling Siswa
            </div>

            <div class="d-flex align-items-center gap-3 ms-auto">
                <button type="button" class="btn btn-sos-pulse" data-bs-toggle="modal" data-bs-target="#modalSOS">
                    <i class="bi bi-telephone-fill me-1"></i> SOS Darurat
                </button>
                <div class="position-relative fs-5 px-1 text-secondary" role="button">
                    <i class="bi bi-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                </div>

                <div class="dropdown">
                    <div class="d-flex align-items-center gap-2" role="button" data-bs-toggle="dropdown">
                        <div class="avatar-circle">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div class="d-none d-sm-block text-start">
                            <span class="d-block fw-bold text-dark small">{{ Auth::guard('siswa')->user()->nama_lengkap }}</span>
                            <small class="text-muted" style="font-size: 0.75rem;">{{ Auth::guard('siswa')->user()->kelas }}</small>
                        </div>
                        <i class="bi bi-chevron-down text-muted small ms-1"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                        <li class="px-3 py-2 border-bottom">
                            <small class="text-muted d-block">NISN / NIM:</small>
                            <span class="fw-bold">{{ Auth::guard('siswa')->user()->nisn }}</span>
                        </li>
                        <li>
                            <form action="{{ route('siswa.logout') }}" method="POST" class="p-1">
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

        <!-- Dynamic Content -->
        <main class="content-area">
            @yield('content')
        </main>
    </div>

    <!-- Modal SOS -->
    <div class="modal fade" id="modalSOS" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-danger text-white py-3">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Bantuan Darurat (SOS)
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted mb-3">Jika mengalami ancaman bahaya fisik, bullying berat, atau krisis darurat:</p>
                    <div class="list-group gap-2">
                        <a href="https://wa.me/6281234567890?text=Halo%20Ibu%20Ratna,%20saya%20butuh%20bantuan%20darurat%20BK" target="_blank" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center p-3 rounded-3 border">
                            <div>
                                <h6 class="fw-bold mb-1 text-primary"><i class="bi bi-whatsapp text-success me-2"></i> WhatsApp Guru BK (Ibu Ratna)</h6>
                                <small class="text-muted">Ruang BK Lt. 2 - Respon Cepat</small>
                            </div>
                            <span class="badge bg-success rounded-pill px-3 py-2">Hubungi</span>
                        </a>
                        <div class="list-group-item p-3 rounded-3 border">
                            <h6 class="fw-bold mb-1 text-danger"><i class="bi bi-telephone-fill me-2"></i> Hotline Sahabat Anak (KemenPPPA)</h6>
                            <span class="badge bg-danger fs-6">Telepon: 129</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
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
    @stack('scripts')
</body>
</html>
