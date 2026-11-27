<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Guru BK - Project-BK</title>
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
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .login-card-container {
            width: 100%;
            max-width: 900px;
            background-color: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
        }
        .left-panel {
            background-color: #0f172a;
            color: #ffffff;
            padding: 3.5rem 2.5rem;
            flex: 1 1 50%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .right-panel {
            flex: 1 1 50%;
            padding: 4rem 3.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: #ffffff;
        }
        .form-control-custom {
            height: 48px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
        }
        .btn-login-dark {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: 700;
            height: 48px;
            border-radius: 10px;
            border: none;
            width: 100%;
            font-size: 1rem;
        }
        .btn-login-dark:hover {
            background-color: #1e293b;
            color: #ffffff;
        }
        @media (max-width: 768px) {
            .left-panel { flex: 1 1 100%; padding: 2.5rem 1.75rem; }
            .right-panel { flex: 1 1 100%; padding: 2.5rem 1.75rem; }
        }
    </style>
</head>
<body>

    <div class="login-card-container">
        <!-- Kolom Kiri -->
        <div class="left-panel">
            <div>
                <span class="badge bg-primary px-3 py-2 rounded-pill fw-semibold mb-3">Portal Konselor Sekolah</span>
                <h2 class="fw-bold mb-2">Panel Guru BK</h2>
                <p class="text-white-50">Monitoring pengaduan siswa, penjadwalan konseling, evaluasi hasil tes minat bakat, dan komunikasi privat.</p>
            </div>

            <div class="small text-white-50">
                <i class="bi bi-shield-lock me-1"></i> Terenkripsi & Akses Khusus Tenaga Pendidik BK
            </div>
        </div>

        <!-- Kolom Kanan: Form Login -->
        <div class="right-panel">
            <h3 class="fw-bold text-dark mb-4">Masuk Guru BK</h3>

            @if($errors->any())
                <div class="alert alert-danger py-2 small rounded-3 mb-3">
                    <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('guru.login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">Username Guru BK</label>
                    <input type="text" name="username" value="{{ old('username') }}" class="form-control form-control-custom" placeholder="Masukkan Username Guru BK" required autofocus>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary small">Password</label>
                    <input type="password" name="password" class="form-control form-control-custom" placeholder="Masukkan Password" required>
                </div>

                <div class="mb-4">
                    <button type="submit" class="btn btn-login-dark">
                        Masuk ke Panel Guru BK
                    </button>
                </div>

                <div class="text-center">
                    <a href="{{ route('siswa.loginPage') }}" class="text-decoration-underline text-secondary small fw-semibold">
                        &larr; Kembali ke Login Siswa
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- SweetAlert2 Scripts -->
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
</body>
</html>
