@extends('v_layouts.app_siswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom bg-white">
            <div class="card-body p-4 p-md-5">
                <div class="border-bottom pb-3 mb-4">
                    <h4 class="fw-bold text-dark mb-1">Pengajuan Booking Jadwal Konseling</h4>
                    <p class="text-muted small mb-0">Tentukan waktu yang nyaman untuk berkonsultasi langsung di Ruang Bimbingan Konseling.</p>
                </div>

                <form action="{{ route('siswa.jadwal.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Pilih Guru BK Pembimbing <span class="text-danger">*</span></label>
                        <select name="guru_bk_id" class="form-select @error('guru_bk_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Guru BK --</option>
                            @foreach($guruList as $guru)
                                <option value="{{ $guru->id }}" {{ old('guru_bk_id') == $guru->id ? 'selected' : '' }}>{{ $guru->nama }}</option>
                            @endforeach
                        </select>
                        @error('guru_bk_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark">Tanggal Sesi <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_sesi" value="{{ old('tanggal_sesi', date('Y-m-d', strtotime('+1 day'))) }}" class="form-control @error('tanggal_sesi') is-invalid @enderror" min="{{ date('Y-m-d') }}" required>
                            @error('tanggal_sesi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark">Jam Sesi Konseling <span class="text-danger">*</span></label>
                            <select name="jam_sesi" class="form-select @error('jam_sesi') is-invalid @enderror" required>
                                <option value="">-- Pilih Jam --</option>
                                <option value="08:00 - 09:00 WIB" {{ old('jam_sesi') == '08:00 - 09:00 WIB' ? 'selected' : '' }}>08:00 - 09:00 WIB</option>
                                <option value="09:00 - 10:00 WIB" {{ old('jam_sesi') == '09:00 - 10:00 WIB' ? 'selected' : '' }}>09:00 - 10:00 WIB</option>
                                <option value="10:30 - 11:30 WIB" {{ old('jam_sesi') == '10:30 - 11:30 WIB' ? 'selected' : '' }}>10:30 - 11:30 WIB</option>
                                <option value="13:00 - 14:00 WIB" {{ old('jam_sesi') == '13:00 - 14:00 WIB' ? 'selected' : '' }}>13:00 - 14:00 WIB</option>
                                <option value="14:00 - 15:00 WIB" {{ old('jam_sesi') == '14:00 - 15:00 WIB' ? 'selected' : '' }}>14:00 - 15:00 WIB</option>
                            </select>
                            @error('jam_sesi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">No. WhatsApp Aktif <span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text bg-light text-success"><i class="bi bi-whatsapp"></i></span>
                            <input type="text" name="no_wa" value="{{ old('no_wa', $siswa->no_wa ?? '') }}" class="form-control @error('no_wa') is-invalid @enderror" placeholder="Contoh: 081234567890" required>
                            @error('no_wa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted d-block mt-1">Nomor WhatsApp disimpan ke data siswa agar Guru BK mudah mengonfirmasi jadwal sesi Anda.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Catatan / Topik yang Ingin Dibahas</label>
                        <textarea name="catatan" rows="4" class="form-control @error('catatan') is-invalid @enderror" placeholder="Contoh: Diskusi hasil tes bakat minat jurusan kuliah, kendala belajar, dll...">{{ old('catatan') }}</textarea>
                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('siswa.jadwal.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">Batal</a>
                        <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold">
                            <i class="bi bi-calendar-check-fill me-1"></i> Ajukan Jadwal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
