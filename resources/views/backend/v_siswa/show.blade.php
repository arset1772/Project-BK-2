@extends('v_layouts.app_guru')

@section('content')
<div class="mb-3">
    <a href="{{ route('backend.siswa.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Siswa
    </a>
</div>

<div class="row g-4">
    <!-- Profil Singkat -->
    <div class="col-md-4">
        <div class="card card-custom p-4 bg-white text-center">
            <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-inline-flex mb-3 mx-auto" style="width: 80px; height: 80px; align-items: center; justify-content: center;">
                <i class="bi bi-person-fill fs-1"></i>
            </div>
            <h5 class="fw-bold text-dark mb-1">{{ $siswa->nama_lengkap }}</h5>
            <p class="text-muted small mb-3">{{ $siswa->kelas }} | NISN: {{ $siswa->nisn }}</p>
            <div class="border-top pt-3 text-start small">
                <p class="mb-1 text-muted">WhatsApp: <strong class="text-success">{{ $siswa->no_wa ?? '-' }}</strong></p>
                <p class="mb-0 text-muted">Terdaftar Sejak: {{ $siswa->created_at->format('d M Y') }}</p>
            </div>
        </div>
    </div>

    <!-- Riwayat Aktivitas BK -->
    <div class="col-md-8">
        <div class="card card-custom p-4 bg-white mb-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-compass text-primary me-2"></i> Riwayat Tes Bakat & Minat Kuliah</h6>
            @forelse($siswa->hasilTes as $tes)
                <div class="p-3 border rounded-3 mb-2 bg-light">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="text-primary">{{ $tes->rekomendasi_jurusan }}</strong>
                        <small class="text-muted">{{ $tes->created_at->translatedFormat('d M Y, H:i') }}</small>
                    </div>
                    <small class="text-muted d-block">{{ $tes->daftar_prodi }}</small>
                </div>
            @empty
                <p class="text-muted small mb-0">Siswa belum mengikuti tes bakat minat.</p>
            @endforelse
        </div>

        <div class="card card-custom p-4 bg-white">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-calendar-event text-warning me-2"></i> Riwayat Sesi Konseling</h6>
            @forelse($siswa->jadwalKonseling as $jdw)
                <div class="p-3 border rounded-3 mb-2 bg-light">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong>{{ \Carbon\Carbon::parse($jdw->tanggal_sesi)->translatedFormat('d F Y') }} ({{ $jdw->jam_sesi }})</strong>
                        <span class="badge bg-secondary">{{ ucfirst($jdw->status) }}</span>
                    </div>
                    <small class="text-muted d-block">Catatan: {{ $jdw->catatan ?? '-' }}</small>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada riwayat konseling dengan siswa ini.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
