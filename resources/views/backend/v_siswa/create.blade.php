@extends('v_layouts.app_guru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom bg-white p-4 p-md-5">
            <div class="border-bottom pb-3 mb-4">
                <h4 class="fw-bold text-dark mb-1">Tambah Akun Siswa Baru</h4>
                <p class="text-muted small mb-0">Siswa dapat login menggunakan NISN dan PIN yang didaftarkan di sini.</p>
            </div>

            <form action="{{ route('backend.siswa.store') }}" method="POST">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-dark">NISN (10 Digit) <span class="text-danger">*</span></label>
                        <input type="text" name="nisn" value="{{ old('nisn') }}" class="form-control @error('nisn') is-invalid @enderror" placeholder="Contoh: 0071234567" required>
                        @error('nisn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-dark">PIN Login (Minimal 4 Angka) <span class="text-danger">*</span></label>
                        <input type="password" name="password_pin" value="{{ old('password_pin', '123456') }}" class="form-control @error('password_pin') is-invalid @enderror" required>
                        @error('password_pin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="form-control @error('nama_lengkap') is-invalid @enderror" placeholder="Masukkan nama lengkap siswa" required>
                    @error('nama_lengkap')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-dark">Kelas <span class="text-danger">*</span></label>
                        <input type="text" name="kelas" value="{{ old('kelas') }}" class="form-control @error('kelas') is-invalid @enderror" placeholder="Contoh: XII RPL 1 / XI MIPA 2" required>
                        @error('kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-dark">Nomor WhatsApp</label>
                        <input type="text" name="no_wa" value="{{ old('no_wa') }}" class="form-control @error('no_wa') is-invalid @enderror" placeholder="Contoh: 081234567890">
                        @error('no_wa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('backend.siswa.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">Batal</a>
                    <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold">
                        <i class="bi bi-save me-1"></i> Simpan Data Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
