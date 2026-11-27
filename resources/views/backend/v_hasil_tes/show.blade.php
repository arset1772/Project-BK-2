@extends('v_layouts.app_guru')

@section('content')
@php
    /** @var \App\Models\HasilTesSiswa $hasil */
@endphp
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <a href="{{ route('backend.hasil-tes.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill mb-2">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Hasil Tes
        </a>
        <h4 class="fw-bold text-dark mb-0">Evaluasi Hasil Tes Bakat & Minat Siswa</h4>
        <small class="text-muted">Detail analisis potensi karir dan rincian jawaban kuesioner siswa.</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('backend.hasil-tes.cetak', $hasil->id) }}" target="_blank" class="btn btn-teal btn-sm px-3 shadow-sm">
            <i class="bi bi-printer me-1"></i> Cetak Lembar Hasil
        </a>
    </div>
</div>

<!-- Informasi Siswa -->
<div class="card card-custom p-4 bg-white mb-4">
    <div class="row align-items-center g-3">
        <div class="col-md-8">
            <span class="badge bg-primary px-3 py-1 rounded-pill mb-2">Profil Peserta Tes</span>
            <h5 class="fw-bold text-dark mb-1">{{ $hasil->siswa->nama_lengkap ?? 'Siswa' }}</h5>
            <div class="d-flex flex-wrap gap-3 text-muted small">
                <span><i class="bi bi-card-text me-1"></i> NISN: <strong>{{ $hasil->siswa->nisn ?? '-' }}</strong></span>
                <span><i class="bi bi-mortarboard me-1"></i> Kelas: <strong>{{ $hasil->siswa->kelas ?? '-' }}</strong></span>
                <span><i class="bi bi-whatsapp me-1"></i> WhatsApp: <strong>{{ $hasil->siswa->no_wa ?? '-' }}</strong></span>
            </div>
        </div>
        <div class="col-md-4 text-md-end">
            <small class="text-muted d-block">Waktu Pengerjaan:</small>
            <span class="fw-bold text-dark">{{ $hasil->created_at->translatedFormat('l, d F Y') }}</span>
            <div class="text-muted small">{{ $hasil->created_at->format('H:i') }} WIB</div>
        </div>
    </div>
</div>

<!-- Kartu Rekomendasi Utama -->
<div class="card card-custom border-0 text-white mb-4 overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold">
                <i class="bi bi-trophy-fill me-1"></i> Rekomendasi Bidang Jurusan Utama
            </span>
        </div>
        <h2 class="display-6 fw-bold mb-3 text-warning">{{ $hasil->rekomendasi_jurusan }}</h2>
        <p class="lead fs-6 text-light opacity-90 mb-4" style="line-height: 1.8;">
            {{ $hasil->alasan_kecocokan }}
        </p>

        <div class="p-3 bg-white bg-opacity-10 rounded-3 border border-light border-opacity-25">
            <h6 class="fw-bold text-white mb-2"><i class="bi bi-mortarboard-fill me-2 text-warning"></i> Program Studi Perguruan Tinggi yang Direkomendasikan:</h6>
            <p class="mb-0 text-white-50">{{ $hasil->daftar_prodi }}</p>
        </div>
    </div>
</div>

<!-- Progress Bar Distribusi Skor 5 Kategori -->
<div class="card card-custom bg-white mb-4">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-bar-chart-line me-2 text-primary"></i> Distribusi Skor Minat Per Kategori (Total 10 Soal)</h6>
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
        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-card-checklist me-2 text-primary"></i> Rincian 10 Pilihan Jawaban Siswa</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 50px;">No</th>
                        <th>Pertanyaan Kuesioner</th>
                        <th>Jawaban yang Dipilih Siswa</th>
                        <th class="text-center" style="width: 150px;">Kategori</th>
                    </tr>
                </thead>
                <tbody>
                    @if(!empty($hasil->jawaban_detail) && is_array($hasil->jawaban_detail))
                        @foreach($hasil->jawaban_detail as $item)
                        <tr>
                            <td class="ps-4 fw-bold text-muted">{{ $item['nomor'] ?? '-' }}</td>
                            <td class="fw-semibold text-dark">{{ $item['pertanyaan'] ?? '-' }}</td>
                            <td>
                                <strong class="text-primary">{{ $item['kode_jawaban'] ?? '-' }}.</strong> {{ $item['teks_jawaban'] ?? '-' }}
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary px-3 py-1 rounded-pill">{{ $item['kategori'] ?? '-' }}</span>
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Rincian jawaban tidak tersedia.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
