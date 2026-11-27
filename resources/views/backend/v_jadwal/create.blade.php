@extends('v_layouts.app_guru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom bg-white p-4 p-md-5">
            <div class="border-bottom pb-3 mb-4">
                <h4 class="fw-bold text-dark mb-1">Buat Jadwal Sesi Konseling Baru</h4>
                <p class="text-muted small mb-0">Panggil siswa untuk sesi konseling tindak lanjut atau bimbingan khusus.</p>
            </div>

            <form action="{{ route('backend.jadwal.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Pilih Siswa <span class="text-danger">*</span></label>
                    <select name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($siswaList as $s)
                            <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} ({{ $s->kelas }} - NISN: {{ $s->nisn }})</option>
                        @endforeach
                    </select>
                    @error('siswa_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-dark">Tanggal Sesi <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_sesi" value="{{ old('tanggal_sesi', date('Y-m-d')) }}" class="form-control @error('tanggal_sesi') is-invalid @enderror" required>
                        @error('tanggal_sesi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-dark">Jam Sesi <span class="text-danger">*</span></label>
                        <select name="jam_sesi" class="form-select @error('jam_sesi') is-invalid @enderror" required>
                            <option value="08:00 - 09:00 WIB">08:00 - 09:00 WIB</option>
                            <option value="09:00 - 10:00 WIB" selected>09:00 - 10:00 WIB</option>
                            <option value="10:30 - 11:30 WIB">10:30 - 11:30 WIB</option>
                            <option value="13:00 - 14:00 WIB">13:00 - 14:00 WIB</option>
                            <option value="14:00 - 15:00 WIB">14:00 - 15:00 WIB</option>
                        </select>
                        @error('jam_sesi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-dark">Catatan / Alasan Pemanggilan</label>
                    <textarea name="catatan" rows="4" class="form-control @error('catatan') is-invalid @enderror" placeholder="Contoh: Konsultasi pemetaan bakat minat, tindak lanjut pengaduan, evaluasi nilai akademik...">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('backend.jadwal.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">Batal</a>
                    <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold">
                        <i class="bi bi-save me-1"></i> Simpan Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
