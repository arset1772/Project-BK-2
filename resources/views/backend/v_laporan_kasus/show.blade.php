@extends('v_layouts.app_guru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <a href="{{ route('backend.laporan-kasus.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill mb-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Kasus
        </a>

        <div class="card card-custom p-4 p-md-5 bg-white mb-4">
            <div class="d-flex justify-content-between align-items-start mb-4 border-bottom pb-3">
                <div>
                    <span class="badge bg-danger px-3 py-2 rounded-pill fw-bold mb-2">Kasus #{{ $laporan->id }}</span>
                    <h3 class="fw-bold text-dark mb-0">{{ $laporan->kategori_masalah }}</h3>
                    <small class="text-muted"><i class="bi bi-clock me-1"></i> Masuk pada: {{ $laporan->created_at->translatedFormat('d F Y, H:i') }} WIB</small>
                </div>
                <div>
                    @if($laporan->status == 'menunggu')
                        <span class="badge bg-warning text-dark fs-6 px-3 py-2 rounded-pill">Menunggu</span>
                    @elseif($laporan->status == 'diproses')
                        <span class="badge bg-primary fs-6 px-3 py-2 rounded-pill">Diproses</span>
                    @else
                        <span class="badge bg-success fs-6 px-3 py-2 rounded-pill">Selesai</span>
                    @endif
                </div>
            </div>

            <div class="card bg-light border-0 p-3 rounded-3 mb-4">
                <h6 class="fw-bold text-dark mb-2"><i class="bi bi-person-bounding-box me-1 text-primary"></i> Data Pelapor:</h6>
                @if($laporan->is_anonim)
                    <div class="alert alert-secondary mb-0 py-2">
                        <i class="bi bi-incognito me-1"></i> <strong>Laporan Anonim:</strong> Siswa memilih menyembunyikan identitas diri. Lindungi kerahasiaan siswa ini.
                    </div>
                @else
                    <div class="row">
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Nama Lengkap:</small>
                            <span class="fw-bold text-dark">{{ $laporan->siswa->nama_lengkap ?? '-' }}</span>
                        </div>
                        <div class="col-sm-3">
                            <small class="text-muted d-block">Kelas:</small>
                            <span class="fw-bold text-dark">{{ $laporan->siswa->kelas ?? '-' }}</span>
                        </div>
                        <div class="col-sm-3">
                            <small class="text-muted d-block">WhatsApp:</small>
                            <span class="fw-bold text-success">{{ $laporan->siswa->no_wa ?? '-' }}</span>
                        </div>
                    </div>
                @endif
            </div>

            <div class="mb-4">
                <h6 class="fw-bold text-dark mb-2"><i class="bi bi-chat-left-quote-fill me-1 text-danger"></i> Kronologi & Penjelasan Masalah:</h6>
                <div class="p-3 border rounded-3 bg-white text-secondary" style="white-space: pre-line; line-height: 1.8;">
                    {{ $laporan->deskripsi }}
                </div>
            </div>

            <!-- Form Update Status -->
            <div class="card bg-light border-0 p-4 rounded-3">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-gear-fill me-1 text-secondary"></i> Tindakan / Perbarui Status Penanganan:</h6>
                <form action="{{ route('backend.laporan-kasus.status', $laporan->id) }}" method="POST" class="d-flex flex-wrap gap-2 align-items-center">
                    @csrf
                    @method('PUT')
                    <select name="status" class="form-select w-auto">
                        <option value="menunggu" {{ $laporan->status == 'menunggu' ? 'selected' : '' }}>Menunggu Respon</option>
                        <option value="diproses" {{ $laporan->status == 'diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                        <option value="selesai" {{ $laporan->status == 'selesai' ? 'selected' : '' }}>Kasus Selesai Ditangani</option>
                    </select>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-check-circle me-1"></i> Update Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
