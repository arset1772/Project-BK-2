@extends('v_layouts.app_guru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-1"><i class="bi bi-calendar-check text-primary me-2"></i> Manajemen Jadwal Konseling</h4>
        <p class="text-muted small mb-0">Kelola persetujuan sesi konseling siswa dan pencatatan logbook rahasia.</p>
    </div>
    <a href="{{ route('backend.jadwal.create') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm">
        <i class="bi bi-calendar-plus me-1"></i> Buat Jadwal Sesi Baru
    </a>
</div>

<div class="card card-custom bg-white">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Siswa</th>
                        <th>Tanggal & Jam Sesi</th>
                        <th>Pengaju</th>
                        <th>Catatan / Kebutuhan</th>
                        <th>Status Sesi</th>
                        <th class="text-center">Aksi / Logbook</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwalList as $index => $row)
                    <tr>
                        <td class="ps-4 fw-semibold text-muted">{{ $index + 1 }}</td>
                        <td>
                            <strong class="text-dark">{{ $row->siswa->nama_lengkap ?? 'Siswa' }}</strong>
                            <small class="text-muted d-block">{{ $row->siswa->kelas ?? '-' }} (NISN: {{ $row->siswa->nisn ?? '-' }})</small>
                            @if(!empty($row->siswa->no_wa))
                                <small class="text-success d-block"><i class="bi bi-whatsapp me-1"></i>{{ $row->siswa->no_wa }}</small>
                            @endif
                        </td>
                        <td>
                            <i class="bi bi-calendar3 me-1 text-primary"></i> {{ \Carbon\Carbon::parse($row->tanggal_sesi)->translatedFormat('d M Y') }}
                            <small class="badge bg-light text-dark border d-block w-auto mt-1">{{ $row->jam_sesi }}</small>
                        </td>
                        <td>
                            <span class="badge {{ $row->pengaju == 'siswa' ? 'bg-info text-dark' : 'bg-secondary' }}">
                                {{ ucfirst($row->pengaju) }}
                            </span>
                        </td>
                        <td><small class="text-muted">{{ $row->catatan ?? '-' }}</small></td>
                        <td>
                            @if($row->status == 'diajukan')
                                <span class="badge bg-warning text-dark px-2 py-1">Diajukan Siswa</span>
                            @elseif($row->status == 'disetujui')
                                <span class="badge bg-success px-2 py-1">Disetujui</span>
                            @elseif($row->status == 'selesai')
                                <span class="badge bg-secondary px-2 py-1">Selesai</span>
                            @else
                                <span class="badge bg-danger px-2 py-1">Ditolak</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="dropdown d-inline-block">
                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                                    Pilih Aksi
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                    @if($row->status == 'diajukan')
                                    <li>
                                        <form action="{{ route('backend.jadwal.status', $row->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="disetujui">
                                            <button type="submit" class="dropdown-item text-success"><i class="bi bi-check-circle me-2"></i> Setujui Sesi</button>
                                        </form>
                                    </li>
                                    <li>
                                        <form action="{{ route('backend.jadwal.status', $row->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="ditolak">
                                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-x-circle me-2"></i> Tolak Sesi</button>
                                        </form>
                                    </li>
                                    @endif

                                    <!-- Catat Logbook Rahasia -->
                                    <li>
                                        @if($row->logbook)
                                            <a class="dropdown-item text-primary" href="{{ route('backend.logbook.show', $row->logbook->id) }}">
                                                <i class="bi bi-file-earmark-lock-fill me-2"></i> Lihat Logbook Rahasia
                                            </a>
                                        @else
                                            <a class="dropdown-item text-primary" href="{{ route('backend.logbook.create', $row->id) }}">
                                                <i class="bi bi-pencil-square me-2"></i> Catat Logbook Rahasia
                                            </a>
                                        @endif
                                    </li>

                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('backend.jadwal.destroy', $row->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="dropdown-item text-danger show_confirm" data-konf-delete="Jadwal Konseling Siswa {{ $row->siswa->nama_lengkap ?? '' }}">
                                                <i class="bi bi-trash me-2"></i> Hapus Jadwal
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Belum ada jadwal sesi konseling.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
