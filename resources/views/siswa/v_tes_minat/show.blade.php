@extends('v_layouts.app_siswa')

@section('content')
@php
    /** @var \App\Models\HasilTesSiswa $hasil */
@endphp
<div class="mb-4">
    <a href="{{ route('siswa.tes-minat.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill mb-2">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Tes
    </a>
    <h3 class="fw-bold text-dark mb-1">Hasil Evaluasi Bakat & Minat Kuliah</h3>
    <p class="text-muted small">Waktu Tes: {{ $hasil->created_at->translatedFormat('d F Y, H:i') }} WIB | Siswa: {{ $hasil->siswa->nama_lengkap ?? 'Siswa' }} ({{ $hasil->siswa->kelas ?? '-' }})</p>
</div>

<!-- Kartu Rekomendasi Utama -->
<div class="card card-custom border-0 text-white mb-4 overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold">
                <i class="bi bi-trophy-fill me-1"></i> Rekomendasi Jurusan Dominan
            </span>
        </div>
        <h1 class="display-6 fw-bold mb-3 text-warning">{{ $hasil->rekomendasi_jurusan }}</h1>
        <p class="lead fs-6 text-light opacity-90 mb-4" style="line-height: 1.8;">
            {{ $hasil->alasan_kecocokan }}
        </p>

        <div class="p-3 bg-white bg-opacity-10 rounded-3 border border-light border-opacity-25">
            <h6 class="fw-bold text-white mb-2"><i class="bi bi-mortarboard-fill me-2 text-warning"></i> Program Studi Perguruan Tinggi yang Disarankan:</h6>
            <p class="mb-0 text-white-50">{{ $hasil->daftar_prodi }}</p>
        </div>
    </div>
</div>

<!-- Progress Bar Distribusi Skor 5 Kategori -->
<div class="card card-custom bg-white mb-4">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-bar-chart-line me-2 text-primary"></i> Perbandingan Skor Kategori Jurusan (Total 10 Soal)</h6>
    </div>
    <div class="card-body p-4">
        @php
            $kategoriLabels = [
                'IT' => ['nama' => 'Teknik & Teknologi Informasi', 'color' => 'bg-primary'],
                'BISNIS' => ['nama' => 'Bisnis, Ekonomi & Manajemen', 'color' => 'bg-success'],
                'KESEHATAN' => ['nama' => 'Kesehatan & Kedokteran', 'color' => 'bg-danger'],
                'SOSIAL' => ['nama' => 'Psikologi, Pendidikan & Sosial', 'color' => 'bg-info text-dark'],
                'DESAIN' => ['nama' => 'Seni, Desain & Komunikasi', 'color' => 'bg-warning text-dark'],
            ];
            $skorArr = $hasil->skor_kategori ?? [];
        @endphp

        <div class="row g-4">
            @foreach($kategoriLabels as $kode => $meta)
            @php
                $val = $skorArr[$kode] ?? 0;
                $pct = ($val / 10) * 100;
            @endphp
            <div class="col-md-6">
                <div class="d-flex justify-content-between mb-1">
                    <span class="fw-semibold text-secondary small">{{ $meta['nama'] }}</span>
                    <span class="fw-bold small">{{ $val }} / 10 Soal ({{ $pct }}%)</span>
                </div>
                <div class="progress" style="height: 14px; border-radius: 10px;">
                    <div class="progress-bar {{ $meta['color'] }}" role="progressbar" @style(['width' => $pct . '%']) aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Ringkasan 10 Jawaban Siswa -->
<div class="card card-custom bg-white mb-4">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-card-checklist me-2 text-primary"></i> Rincian 10 Pilihan Jawaban Anda</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 50px;">No</th>
                        <th>Pertanyaan Kuesioner</th>
                        <th>Jawaban yang Dipilih</th>
                        <th class="text-center" style="width: 150px;">Kategori Jurusan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hasil->jawaban_detail as $item)
                    <tr>
                        <td class="ps-4 fw-bold text-muted">{{ $item['nomor'] }}</td>
                        <td class="fw-semibold text-dark">{{ $item['pertanyaan'] }}</td>
                        <td>
                            <strong class="text-primary">{{ $item['kode_jawaban'] }}.</strong> {{ $item['teks_jawaban'] }}
                        </td>
                        <td class="text-center">
                            <span class="badge bg-secondary px-3 py-1 rounded-pill">{{ $item['kategori'] }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
