@extends('v_layouts.app_siswa')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold text-dark mb-1">Dashboard Siswa ({{ $siswa->nama_lengkap }})</h4>
    <p class="text-muted small mb-0">Selamat datang di sistem pendampingan dan bimbingan konseling digital.</p>
</div>

<!-- 4 Cards Grid Sesuai Screenshot Kanan Atas -->
<div class="row g-4">
    <!-- Card 1: Tes Bakat & Minat -->
    <div class="col-md-6 col-xl-6">
        <div class="card card-custom p-4 h-100">
            <h5 class="fw-bold text-dark mb-1">Tes Bakat & Minat</h5>
            <p class="text-muted small mb-3">10 question yang selesai</p>

            <div class="row align-items-center g-3 my-2">
                <!-- Circular Donut Badge -->
                <div class="col-auto">
                    @php
                        $totalSelesai = $tesTerakhir ? 10 : 2;
                        $dashVal = ($totalSelesai / 10) * 100;
                    @endphp
                    <div class="position-relative d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                        <svg viewBox="0 0 36 36" class="w-100 h-100" style="transform: rotate(-90deg);">
                            <path stroke="#e2e8f0" stroke-width="3.5" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                            <path stroke="#0f766e" stroke-dasharray="{{ $dashVal }}, 100" stroke-width="3.5" stroke-linecap="round" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                        </svg>
                        <div class="position-absolute text-center">
                            <span class="d-block fw-bold fs-6 text-dark">{{ $totalSelesai }}/10</span>
                            <small class="text-muted" style="font-size: 0.65rem;">Selesai</small>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <ul class="list-unstyled mb-3 small text-muted">
                        <li class="mb-1"><span class="badge bg-teal rounded-circle me-1" style="background:#0f766e;">&bull;</span> 10 question pilihan ganda</li>
                        <li><span class="badge bg-warning rounded-circle me-1">&bull;</span> Analisis jurusan dominan otomatis</li>
                    </ul>
                    <a href="{{ route('siswa.tes-minat.create') }}" class="btn btn-teal px-4">
                        {{ $tesTerakhir ? 'Ulangi / Lanjutkan Tes' : 'Lanjutkan Tes' }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2: Laporan Perundungan -->
    <div class="col-md-6 col-xl-6">
        <div class="card card-custom p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <h5 class="fw-bold text-dark mb-1">Laporan Perundungan</h5>
                <p class="text-muted small mb-4">
                    Laporan Perundungan anonim dengan aman dapat laporan baru. Identitas pelapor dilindungi secara mutlak oleh sistem.
                </p>
            </div>
            <div>
                <a href="{{ route('siswa.laporan.create') }}" class="btn btn-teal px-4 w-100">
                    Buat Laporan Baru
                </a>
            </div>
        </div>
    </div>

    <!-- Card 3: Jadwal Konseling Mendatang -->
    <div class="col-md-6 col-xl-6">
        <div class="card card-custom p-4 h-100">
            <h5 class="fw-bold text-dark mb-1">Jadwal Konseling Mendatang</h5>
            <div class="d-flex align-items-center gap-2 text-muted small my-3">
                <i class="bi bi-calendar3 fs-5 text-teal" style="color: #0f766e;"></i>
                @if($jadwalTerdekat)
                    <span>{{ \Carbon\Carbon::parse($jadwalTerdekat->tanggal_sesi)->translatedFormat('d F Y') }} ({{ $jadwalTerdekat->jam_sesi }})</span>
                @else
                    <span>Setiap saat, 2026 - Belum ada jadwal</span>
                @endif
            </div>
            <p class="text-muted small mb-3">
                @if($jadwalTerdekat)
                    Status sesi: <span class="badge bg-success">{{ ucfirst($jadwalTerdekat->status) }}</span>. Temui Guru BK di Ruang Konseling.
                @else
                    Jadwal konseling mendatang akan muncul di sini setelah Anda mengajukan sesi.
                @endif
            </p>
            <a href="{{ route('siswa.jadwal.create') }}" class="btn btn-outline-secondary btn-sm rounded-pill w-auto align-self-start px-3">
                Ajukan Sesi Baru &rarr;
            </a>
        </div>
    </div>

    <!-- Card 4: Tips Keamanan Data -->
    <div class="col-md-6 col-xl-6">
        <div class="card card-custom p-4 h-100">
            <h5 class="fw-bold text-dark mb-1">Tips Keamanan Data</h5>
            <p class="text-muted small my-3" style="line-height: 1.7;">
                Tips keamanan data mengutamakan privasi dan kerahasiaan komunikasi konseling Anda. Jangan bagikan NISN kepada orang lain, dan gunakan Mode Anonim ketika melaporkan insiden sensitif.
            </p>
            <a href="{{ route('siswa.edukasi.index') }}" class="text-decoration-none fw-semibold small" style="color: #0f766e;">
                Pelajari Selengkapnya &rarr;
            </a>
        </div>
    </div>
</div>
@endsection
