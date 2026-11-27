@extends('v_layouts.app_guru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-1"><i class="bi bi-shield-exclamation text-danger me-2"></i> Monitoring Laporan Kasus Siswa</h4>
        <p class="text-muted small mb-0">Kelola pengaduan kasus, ubah status penanganan, dan tangani aduan secara profesional.</p>
    </div>
</div>

<div class="card card-custom bg-white">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Tanggal Lapor</th>
                        <th>Identitas Pelapor</th>
                        <th>Kategori Kasus</th>
                        <th>Kronologi Ringkas</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporanList as $index => $row)
                    <tr>
                        <td class="ps-4 fw-semibold text-muted">{{ $index + 1 }}</td>
                        <td>{{ $row->created_at->translatedFormat('d F Y, H:i') }}</td>
                        <td>
                            @if($row->is_anonim)
                                <span class="badge badge-anonim px-3 py-2 rounded-pill"><i class="bi bi-incognito me-1"></i> Mode Anonim</span>
                            @else
                                <strong class="text-dark">{{ $row->siswa->nama_lengkap ?? 'Siswa' }}</strong>
                                <small class="text-muted d-block">{{ $row->siswa->kelas ?? '-' }} (NISN: {{ $row->siswa->nisn ?? '-' }})</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill fw-bold">{{ $row->kategori_masalah }}</span>
                        </td>
                        <td><small class="text-muted">{{ Str::limit($row->deskripsi, 70) }}</small></td>
                        <td>
                            @if($row->status == 'menunggu')
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu Respon</span>
                            @elseif($row->status == 'diproses')
                                <span class="badge bg-primary px-3 py-2 rounded-pill">Sedang Diproses</span>
                            @else
                                <span class="badge bg-success px-3 py-2 rounded-pill">Kasus Selesai</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('backend.laporan-kasus.show', $row->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                <form action="{{ route('backend.laporan-kasus.destroy', $row->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 show_confirm" data-konf-delete="Laporan Kasus #{{ $row->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Belum ada data laporan kasus yang tercatat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
