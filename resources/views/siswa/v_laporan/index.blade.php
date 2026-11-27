@extends('v_layouts.app_siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-1"><i class="bi bi-shield-exclamation me-2 text-danger"></i> Laporan Pengaduan & Kasus</h4>
        <p class="text-muted small mb-0">Sampaikan keluhan, masalah perundungan, akademik, atau masalah pribadi secara aman dan terlindungi.</p>
    </div>
    <a href="{{ route('siswa.laporan.create') }}" class="btn btn-danger rounded-pill px-4 py-2 fw-semibold shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Buat Laporan Baru
    </a>
</div>

<div class="card card-custom bg-white">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="fw-bold mb-0 text-dark">Daftar Laporan yang Anda Kirimkan</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Tanggal Pengaduan</th>
                        <th>Kategori Masalah</th>
                        <th>Kronologi / Deskripsi</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporanList as $index => $row)
                    <tr>
                        <td class="ps-4 fw-semibold text-muted">{{ $index + 1 }}</td>
                        <td>{{ $row->created_at->translatedFormat('d F Y, H:i') }} WIB</td>
                        <td>
                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill fw-bold">
                                {{ $row->kategori_masalah }}
                            </span>
                        </td>
                        <td>
                            <p class="mb-0 text-muted small" style="max-width: 400px;">{{ $row->deskripsi }}</p>
                        </td>
                        <td class="text-center">
                            @if($row->status == 'menunggu')
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="bi bi-hourglass-split me-1"></i> Menunggu Respon</span>
                            @elseif($row->status == 'diproses')
                                <span class="badge bg-primary px-3 py-2 rounded-pill"><i class="bi bi-gear-fill me-1"></i> Sedang Diproses</span>
                            @else
                                <span class="badge bg-success px-3 py-2 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> Kasus Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-check2-circle fs-1 text-success mb-2 d-block"></i>
                            <h6 class="fw-bold">Tidak Ada Laporan Aktif</h6>
                            <p class="small text-muted">Anda belum pernah membuat laporan atau pengaduan masalah.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
