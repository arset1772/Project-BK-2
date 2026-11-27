@extends('v_layouts.app_siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-1"><i class="bi bi-compass me-2 text-primary"></i> Tes Bakat & Minat Kuliah</h4>
        <p class="text-muted small mb-0">Identifikasi potensi jurusan perguruan tinggi melalui kuesioner 10 pertanyaan komprehensif.</p>
    </div>
    <a href="{{ route('siswa.tes-minat.create') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm">
        <i class="bi bi-pencil-square me-1"></i> Mulai Tes Sekarang
    </a>
</div>

<div class="card card-custom bg-white">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="fw-bold mb-0 text-dark">Riwayat Hasil Tes Bakat & Minat Anda</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Tanggal Tes</th>
                        <th>Rekomendasi Jurusan Dominan</th>
                        <th>Program Studi Pilihan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatTes as $index => $row)
                    <tr>
                        <td class="ps-4 fw-semibold text-muted">{{ $index + 1 }}</td>
                        <td>
                            <i class="bi bi-calendar3 me-1 text-muted"></i>
                            {{ $row->created_at->translatedFormat('d F Y, H:i') }} WIB
                        </td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">
                                <i class="bi bi-star-fill text-warning me-1"></i> {{ $row->rekomendasi_jurusan }}
                            </span>
                        </td>
                        <td>
                            <small class="text-muted">{{ Str::limit($row->daftar_prodi, 60) }}</small>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('siswa.tes-minat.show', $row->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                <i class="bi bi-eye-fill me-1"></i> Lihat Hasil Analisis
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <div class="mb-3"><i class="bi bi-clipboard-x fs-1 text-secondary"></i></div>
                            <h6 class="fw-bold">Belum Ada Riwayat Tes</h6>
                            <p class="small text-muted mb-3">Anda belum pernah mengerjakan kuesioner bakat minat jurusan kuliah.</p>
                            <a href="{{ route('siswa.tes-minat.create') }}" class="btn btn-primary btn-sm rounded-pill px-4">Ikuti Tes Sekarang</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
