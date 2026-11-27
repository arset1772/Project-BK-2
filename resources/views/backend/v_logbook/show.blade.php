@extends('v_layouts.app_guru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <a href="{{ route('backend.jadwal.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill mb-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Jadwal
        </a>

        <div class="card card-custom p-4 p-md-5 bg-white">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                <div>
                    <span class="badge bg-danger px-3 py-2 rounded-pill fw-bold mb-2"><i class="bi bi-shield-lock-fill me-1"></i> Dokumen Rahasia BK</span>
                    <h4 class="fw-bold text-dark mb-0">Logbook Konseling Siswa</h4>
                </div>
                <span class="badge bg-success px-3 py-2 rounded-pill">Sesi Selesai</span>
            </div>

            <div class="card p-3 bg-light border-0 rounded-3 mb-4">
                <div class="row g-2">
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Siswa:</small>
                        <h6 class="fw-bold text-dark mb-0">{{ $logbook->jadwalKonseling->siswa->nama_lengkap ?? '-' }} ({{ $logbook->jadwalKonseling->siswa->kelas ?? '-' }})</h6>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Konselor (Guru BK):</small>
                        <h6 class="fw-bold text-primary mb-0">{{ $logbook->guruBk->nama ?? '-' }}</h6>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h6 class="fw-bold text-dark mb-2"><i class="bi bi-journal-text me-1 text-primary"></i> Catatan Rahasia Guru BK:</h6>
                <div class="p-3 border rounded-3 bg-white text-secondary" style="white-space: pre-line; line-height: 1.8;">
                    {{ $logbook->catatan_rahasia_guru }}
                </div>
            </div>

            <div class="mb-4">
                <h6 class="fw-bold text-dark mb-2"><i class="bi bi-arrow-repeat me-1 text-success"></i> Rencana Tindak Lanjut:</h6>
                <div class="p-3 border rounded-3 bg-white text-secondary" style="white-space: pre-line; line-height: 1.8;">
                    {{ $logbook->tindak_lanjut ?? 'Tidak ada catatan tindak lanjut khusus.' }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
