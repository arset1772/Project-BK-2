<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Bimbingan Konseling - Masuk</title>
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
            max-width: 950px;
            background-color: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
        }
        /* Left Panel: Dark Teal / Forest Pine with 3 Students Illustration */
        .left-panel {
            background-color: #114B44;
            color: #ffffff;
            padding: 3.5rem 2.5rem;
            flex: 1 1 50%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }
        .left-panel h2 {
            font-weight: 800;
            font-size: 1.85rem;
            line-height: 1.3;
            margin-bottom: 0.5rem;
        }
        .left-panel p {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.95rem;
        }
        .konseling-card {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 18px;
            padding: 10px;
            box-shadow: 0 15px 30px -10px rgba(0, 0, 0, 0.3);
            display: inline-block;
            max-width: 100%;
        }
        .konseling-img {
            max-width: 100%;
            width: 380px;
            height: auto;
            border-radius: 12px;
            display: block;
            object-fit: cover;
        }
        /* Right Panel: White Card Form */
        .right-panel {
            flex: 1 1 50%;
            padding: 4rem 3.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: #ffffff;
        }
        .right-panel h3 {
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 1.75rem;
        }
        .form-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 0.5rem;
        }
        .form-control-custom {
            height: 48px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.2s;
        }
        .form-control-custom:focus {
            border-color: #114B44;
            box-shadow: 0 0 0 3px rgba(17, 75, 68, 0.15);
        }
        .btn-login-teal {
            background-color: #114B44;
            color: #ffffff;
            font-weight: 700;
            height: 48px;
            border-radius: 10px;
            border: none;
            width: 100%;
            font-size: 1rem;
            transition: all 0.2s;
        }
        .btn-login-teal:hover {
            background-color: #0c3832;
            color: #ffffff;
        }
        .link-guru {
            color: #114B44;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: underline;
        }
        .link-guru:hover {
            color: #0c3832;
        }
        @media (max-width: 768px) {
            .left-panel { flex: 1 1 100%; padding: 2.5rem 1.75rem; }
            .right-panel { flex: 1 1 100%; padding: 2.5rem 1.75rem; }
        }
    </style>
</head>
<body>

    <div class="login-card-container">
        <!-- Kolom Kiri: Branding & Ilustrasi Siswa -->
        <div class="left-panel">
            <div>
                <h2>Sistem Bimbingan Konseling</h2>
                <p>Sistem Bimbingan Konseling & Pemetaan Minat Karir</p>
            </div>

            <!-- Ilustrasi Sesi Konseling Guru BK & Siswa -->
            <div class="text-center my-auto py-3">
                <div class="konseling-card">
                    <img src="{{ asset('images/konseling_siswa.png') }}" alt="Ilustrasi Bimbingan Konseling" class="img-fluid konseling-img">
                </div>
            </div>

            <div class="small opacity-75">
                <i class="bi bi-shield-check me-1"></i> Layanan Konseling & Pemetaan Minat Berbasis Siswa
            </div>
        </div>

        <!-- Kolom Kanan: Form Masuk ke Sistem -->
        <div class="right-panel">
            <h3>Masuk ke Sistem</h3>

            @if($errors->any())
                <div class="alert alert-danger py-2 small rounded-3 mb-3">
                    <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('siswa.login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="form-control form-control-custom" placeholder="Masukkan nama lengkap Anda" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label">NISN / NIM</label>
                    <input type="text" name="nisn" value="{{ old('nisn') }}" class="form-control form-control-custom" placeholder="Masukkan nomor induk siswa nasional" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Kelas</label>
                    <input type="text" name="kelas" value="{{ old('kelas') }}" class="form-control form-control-custom" placeholder="Contoh: XII RPL 1 atau XI MIPA 2" required>
                </div>

                <div class="mb-2">
                    <button type="submit" class="btn btn-login-teal">
                        Masuk
                    </button>
                </div>

                <div class="text-center">
                    <a href="{{ route('guru.loginPage') }}" class="link-guru">
                        Login Guru BK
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
