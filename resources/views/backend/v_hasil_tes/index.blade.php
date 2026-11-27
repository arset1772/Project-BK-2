@extends('v_layouts.app_guru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-0">Hasil Tes Bakat & Minat Siswa</h4>
        <small class="text-muted">Daftar evaluasi pemetaan potensi minat karir dan rekomendasi jurusan kuliah siswa.</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('backend.laporan.index') }}" class="btn btn-outline-secondary btn-sm px-3 shadow-sm">
            <i class="bi bi-printer me-1"></i> Rekap Laporan
        </a>
    </div>
</div>

<!-- Filter Pencarian -->
<div class="card card-custom p-3 bg-white mb-4">
    <form action="{{ route('backend.hasil-tes.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-9">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="cari" value="{{ $cari ?? '' }}" class="form-control border-start-0" placeholder="Cari berdasarkan nama siswa, NISN, kelas, atau jurusan dominan...">
            </div>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-teal px-4 w-100">
                <i class="bi bi-filter me-1"></i> Cari
            </button>
            @if(!empty($cari))
                <a href="{{ route('backend.hasil-tes.index') }}" class="btn btn-light border px-3" title="Reset">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Tabel Data Hasil Tes -->
<div class="card card-custom bg-white">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-dark">Daftar Riwayat Tes Siswa ({{ $hasilList->total() }} Data)</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 50px;">No</th>
                        <th>Waktu Tes</th>
                        <th>Identitas Siswa</th>
                        <th>Kelas</th>
                        <th>Rekomendasi Jurusan Dominan</th>
                        <th class="text-center" style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hasilList as $index => $row)
                    <tr>
                        <td class="ps-4 fw-semibold text-muted">{{ $hasilList->firstItem() + $index }}</td>
                        <td>
                            <span class="fw-semibold text-dark d-block">{{ $row->created_at->translatedFormat('d M Y') }}</span>
                            <small class="text-muted">{{ $row->created_at->format('H:i') }} WIB</small>
                        </td>
                        <td>
                            <strong class="text-dark d-block">{{ $row->siswa->nama_lengkap ?? 'Siswa Tidak Ditemukan' }}</strong>
                            <small class="text-muted">NISN: {{ $row->siswa->nisn ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border px-2 py-1">
                                {{ $row->siswa->kelas ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-2 rounded-pill">
                                <i class="bi bi-award-fill me-1"></i> {{ $row->rekomendasi_jurusan }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('backend.hasil-tes.show', $row->id) }}" class="btn btn-sm btn-outline-primary px-2 py-1" title="Lihat Detail Hasil">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                <a href="{{ route('backend.hasil-tes.cetak', $row->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary px-2 py-1" title="Cetak Hasil">
                                    <i class="bi bi-printer"></i>
                                </a>
                                <form action="{{ route('backend.hasil-tes.destroy', $row->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger px-2 py-1 show_confirm" data-konf-delete="Hasil Tes {{ $row->siswa->nama_lengkap ?? 'Siswa' }}" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-journal-x fs-1 d-block mb-2 text-secondary opacity-50"></i>
                            Belum ada riwayat hasil tes bakat minat siswa yang tersimpan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($hasilList->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $hasilList->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
