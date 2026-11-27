@extends('v_layouts.app_siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-1"><i class="bi bi-calendar-check me-2 text-primary"></i> Jadwal Konseling Mandiri</h4>
        <p class="text-muted small mb-0">Ajukan sesi tatap muka atau konsultasi langsung bersama Guru BK di ruang konseling.</p>
    </div>
    <a href="{{ route('siswa.jadwal.create') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm">
        <i class="bi bi-calendar-plus me-1"></i> Booking Jadwal Baru
    </a>
</div>

<div class="card card-custom bg-white">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="fw-bold mb-0 text-dark">Daftar Jadwal Konseling Anda</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Guru BK Pembimbing</th>
                        <th>Tanggal Sesi</th>
                        <th>Jam Sesi</th>
                        <th>Catatan Kebutuhan</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwalList as $index => $row)
                    <tr>
                        <td class="ps-4 fw-semibold text-muted">{{ $index + 1 }}</td>
                        <td>
                            <strong class="text-dark">{{ $row->guruBk->nama ?? 'Guru BK' }}</strong>
                        </td>
                        <td>
                            <i class="bi bi-calendar-event me-1 text-primary"></i>
                            {{ \Carbon\Carbon::parse($row->tanggal_sesi)->translatedFormat('d F Y') }}
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $row->jam_sesi }}</span>
                        </td>
                        <td>
                            <small class="text-muted">{{ $row->catatan ?? '-' }}</small>
                        </td>
                        <td class="text-center">
                            @if($row->status == 'diajukan')
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="bi bi-clock me-1"></i> Menunggu Persetujuan</span>
                            @elseif($row->status == 'disetujui')
                                <span class="badge bg-success px-3 py-2 rounded-pill"><i class="bi bi-check2-circle me-1"></i> Disetujui (Siap Sesi)</span>
                            @elseif($row->status == 'selesai')
                                <span class="badge bg-secondary px-3 py-2 rounded-pill"><i class="bi bi-check-all me-1"></i> Sesi Selesai</span>
                            @else
                                <span class="badge bg-danger px-3 py-2 rounded-pill"><i class="bi bi-x-circle me-1"></i> Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x fs-1 text-secondary mb-2 d-block"></i>
                            <h6 class="fw-bold">Belum Ada Pengajuan Jadwal</h6>
                            <p class="small text-muted mb-3">Butuh teman bicara atau arahan karir? Segera ajukan sesi konseling privat.</p>
                            <a href="{{ route('siswa.jadwal.create') }}" class="btn btn-primary btn-sm rounded-pill px-4">Booking Jadwal</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
