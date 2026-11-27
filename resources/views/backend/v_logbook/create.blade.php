@extends('v_layouts.app_guru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <a href="{{ route('backend.jadwal.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill mb-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Jadwal
        </a>

        <div class="card card-custom p-4 p-md-5 bg-white">
            <div class="border-bottom pb-3 mb-4">
                <span class="badge bg-danger px-3 py-2 rounded-pill fw-bold mb-2"><i class="bi bi-shield-lock-fill me-1"></i> Rahasia Guru BK</span>
                <h4 class="fw-bold text-dark mb-1">Pencatatan Logbook Konseling</h4>
                <p class="text-muted small mb-0">Catatan ini bersifat rahasia profesional dan hanya dapat diakses oleh akun Guru BK.</p>
            </div>

            <!-- Info Sesi -->
            <div class="card p-3 bg-light border-0 rounded-3 mb-4">
                <div class="row g-2">
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Nama Siswa:</small>
                        <strong class="text-dark">{{ $jadwal->siswa->nama_lengkap ?? '-' }} ({{ $jadwal->siswa->kelas ?? '-' }})</strong>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Waktu Konseling:</small>
                        <strong class="text-primary">{{ \Carbon\Carbon::parse($jadwal->tanggal_sesi)->translatedFormat('d F Y') }} ({{ $jadwal->jam_sesi }})</strong>
                    </div>
                </div>
            </div>

            <form action="{{ route('backend.logbook.store') }}" method="POST">
                @csrf
                <input type="hidden" name="jadwal_konseling_id" value="{{ $jadwal->id }}">

                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Catatan Rahasia Konseling <span class="text-danger">*</span></label>
                    <textarea name="catatan_rahasia_guru" rows="6" class="form-control @error('catatan_rahasia_guru') is-invalid @enderror" placeholder="Tuliskan dinamika konseling, observasi perilaku siswa, akar masalah, dan hasil sesi secara objektif..." required>{{ old('catatan_rahasia_guru') }}</textarea>
                    @error('catatan_rahasia_guru')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-dark">Rencana Tindak Lanjut (Follow-up)</label>
                    <textarea name="tindak_lanjut" rows="4" class="form-control @error('tindak_lanjut') is-invalid @enderror" placeholder="Contoh: Sesi konseling lanjutan minggu depan, koordinasi dengan wali kelas, pemanggilan orang tua (jika diperlukan)...">{{ old('tindak_lanjut') }}</textarea>
                    @error('tindak_lanjut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('backend.jadwal.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">Batal</a>
                    <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold">
                        <i class="bi bi-lock-fill me-1"></i> Simpan Logbook & Selesaikan Sesi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
