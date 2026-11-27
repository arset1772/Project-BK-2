@extends('v_layouts.app_guru')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold text-dark mb-1"><i class="bi bi-printer text-primary me-2"></i> Rekapitulasi & Cetak Laporan</h4>
    <p class="text-muted small">Cetak laporan resmi bimbingan konseling dengan filter rentang tanggal (Pola Modul Praktikum).</p>
</div>

<div class="row g-4">
    <!-- Cetak Rekap Laporan Kasus -->
    <div class="col-md-6">
        <div class="card card-custom bg-white p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-4">
                    <i class="bi bi-shield-exclamation fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-dark mb-0">Rekap Kasus Pengaduan Siswa</h5>
                    <small class="text-muted">Cetak data pengaduan masuk & status penanganan</small>
                </div>
            </div>

            <form action="{{ route('backend.laporan.cetak-kasus') }}" method="GET" target="_blank">
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Tanggal Awal</label>
                        <input type="date" name="tanggal_awal" value="{{ date('Y-m-01') }}" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" value="{{ date('Y-m-d') }}" class="form-control form-control-sm" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-danger w-100 rounded-pill fw-semibold">
                    <i class="bi bi-printer-fill me-1"></i> Buka Tampilan Cetak Kasus (PDF/Print)
                </button>
            </form>
        </div>
    </div>

    <!-- Cetak Rekap Tes Bakat Minat -->
    <div class="col-md-6">
        <div class="card card-custom bg-white p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-4">
                    <i class="bi bi-compass-fill fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-dark mb-0">Rekap Hasil Tes Bakat & Minat Kuliah</h5>
                    <small class="text-muted">Cetak pemetaan jurusan dominan siswa</small>
                </div>
            </div>

            <form action="{{ route('backend.laporan.cetak-tes') }}" method="GET" target="_blank">
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Tanggal Awal</label>
                        <input type="date" name="tanggal_awal" value="{{ date('Y-m-01') }}" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" value="{{ date('Y-m-d') }}" class="form-control form-control-sm" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-semibold">
                    <i class="bi bi-printer-fill me-1"></i> Buka Tampilan Cetak Hasil Tes (PDF/Print)
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
