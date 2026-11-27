@extends('v_layouts.app_guru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-1"><i class="bi bi-people-fill text-primary me-2"></i> Kelola Data Siswa</h4>
        <p class="text-muted small mb-0">Manajemen akun siswa, data kelas, dan pengaturan PIN login mandiri.</p>
    </div>
    <a href="{{ route('backend.siswa.create') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm">
        <i class="bi bi-person-plus-fill me-1"></i> Tambah Siswa Baru
    </a>
</div>

<div class="card card-custom bg-white">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>NISN</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas</th>
                        <th>No. WhatsApp</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswaList as $index => $row)
                    <tr>
                        <td class="ps-4 fw-semibold text-muted">{{ $index + 1 }}</td>
                        <td><code>{{ $row->nisn }}</code></td>
                        <td><strong class="text-dark">{{ $row->nama_lengkap }}</strong></td>
                        <td><span class="badge bg-light text-dark border">{{ $row->kelas }}</span></td>
                        <td>{{ $row->no_wa ?? '-' }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('backend.siswa.show', $row->id) }}" class="btn btn-sm btn-outline-info rounded-pill px-2 py-1" title="Profil & Riwayat">
                                    <i class="bi bi-person-lines-fill"></i>
                                </a>
                                <a href="{{ route('backend.siswa.edit', $row->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-1" title="Ubah">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('backend.siswa.destroy', $row->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-1 show_confirm" data-konf-delete="Siswa {{ $row->nama_lengkap }}" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Belum ada data siswa terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
