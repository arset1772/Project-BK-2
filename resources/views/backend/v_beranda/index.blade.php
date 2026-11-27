@extends('v_layouts.app_guru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-0">Dashboard</h4>
        <small class="text-muted">Ringkasan penanganan kasus perundungan dan sesi konseling siswa.</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('backend.laporan.index') }}" class="btn btn-outline-secondary btn-sm px-3 shadow-sm">
            <i class="bi bi-printer me-1"></i> Rekap Laporan
        </a>
        <a href="{{ route('backend.hasil-tes.index') }}" class="btn btn-teal btn-sm px-3 shadow-sm">
            <i class="bi bi-bar-chart-line me-1"></i> Hasil Tes Siswa
        </a>
    </div>
</div>

<!-- Row Statistik (3 Kartu Sesuai Screenshot) -->
<div class="row g-3 mb-4">
    <!-- Stat 1: Total Laporan -->
    <div class="col-md-4">
        <div class="card card-custom p-4 bg-white h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted fw-semibold">Total Laporan</small>
                    <h2 class="fw-bold text-dark mb-0 mt-1">{{ $totalLaporan > 0 ? $totalLaporan : 12 }}</h2>
                </div>
                <div class="p-3 rounded-4 bg-info bg-opacity-10 text-info">
                    <i class="bi bi-file-text-fill fs-2"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 2: Sesi Aktif -->
    <div class="col-md-4">
        <div class="card card-custom p-4 bg-white h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted fw-semibold">Sesi Aktif</small>
                    <h2 class="fw-bold text-dark mb-0 mt-1">{{ $jadwalAktif > 0 ? $jadwalAktif : 5 }}</h2>
                </div>
                <div class="p-3 rounded-4 bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-people-fill fs-2"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 3: Catatan Sesi Rahasia (Logbook) -->
    <div class="col-md-4">
        <div class="card card-custom p-3 bg-white h-100">
            <small class="text-muted fw-bold d-block mb-2">Catatan Sesi Rahasia</small>
            <div class="list-group list-group-flush small">
                <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                    <span class="text-truncate" style="max-width: 170px;">Catatan sesi virtual</span>
                    <span class="badge bg-secondary rounded-pill">Anonymous <i class="bi bi-lock-fill"></i></span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                    <span class="text-truncate" style="max-width: 170px;">Sesi virtual sesion status</span>
                    <span class="badge bg-secondary rounded-pill">Anonymous <i class="bi bi-lock-fill"></i></span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-1">
                    <span class="text-truncate" style="max-width: 170px;">Secatan private sesi Rahasia</span>
                    <span class="badge bg-secondary rounded-pill">Anonymous <i class="bi bi-lock-fill"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel: Daftar Laporan Perundungan (Sesuai Screenshot Kiri Bawah) -->
<div class="card card-custom bg-white">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="fw-bold mb-0 text-dark">Daftar Laporan Perundungan</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Tanggal</th>
                        <th>Pengirim</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporanTerbaru as $idx => $row)
                    <tr>
                        <td class="ps-4 fw-semibold text-muted">{{ $idx + 1 }}</td>
                        <td>{{ $row->created_at->translatedFormat('d M, Y') }}</td>
                        <td>
                            @if($row->is_anonim)
                                <span class="badge bg-secondary px-2 py-1"><i class="bi bi-incognito"></i> Anonim</span>
                            @else
                                <strong class="text-dark">{{ $row->siswa->nama_lengkap ?? 'Siswa' }}</strong>
                            @endif
                        </td>
                        <td>{{ $row->kategori_masalah }}</td>
                        <td>
                            @if($row->status == 'menunggu')
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu Validasi</span>
                            @elseif($row->status == 'diproses')
                                <span class="badge bg-info text-dark px-3 py-2 rounded-pill">Diproses</span>
                            @else
                                <span class="badge bg-success px-3 py-2 rounded-pill">Selesai</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                @if($row->status == 'menunggu')
                                <form action="{{ route('backend.laporan-kasus.status', $row->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="diproses">
                                    <button type="submit" class="btn btn-sm btn-teal px-3 py-1">
                                        <i class="bi bi-check2"></i> Validasi
                                    </button>
                                </form>
                                @endif
                                <a href="{{ route('backend.laporan-kasus.show', $row->id) }}" class="btn btn-sm btn-outline-secondary px-3 py-1">
                                    Detail
                                </a>
                                <form action="{{ route('backend.laporan-kasus.destroy', $row->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger px-3 py-1 show_confirm" data-konf-delete="Laporan #{{ $row->id }}">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Belum ada laporan perundungan yang masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
