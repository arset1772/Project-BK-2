@extends('v_layouts.app_siswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom bg-white">
            <div class="card-body p-4 p-md-5">
                <div class="border-bottom pb-3 mb-4">
                    <h4 class="fw-bold text-dark mb-1">Form Pengaduan Masalah / Kasus</h4>
                    <p class="text-muted small mb-0">Layanan ini membantu Anda terbebas dari perundungan, kekerasan, maupun kesulitan belajar.</p>
                </div>

                <form action="{{ route('siswa.laporan.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Kategori Permasalahan <span class="text-danger">*</span></label>
                        <select name="kategori_masalah" class="form-select @error('kategori_masalah') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori Masalah --</option>
                            <option value="Perundungan / Bullying" {{ old('kategori_masalah') == 'Perundungan / Bullying' ? 'selected' : '' }}>Perundungan / Bullying</option>
                            <option value="Kekerasan Fisik / Verbal" {{ old('kategori_masalah') == 'Kekerasan Fisik / Verbal' ? 'selected' : '' }}>Kekerasan Fisik / Verbal</option>
                            <option value="Akademik & Stres Ujian" {{ old('kategori_masalah') == 'Akademik & Stres Ujian' ? 'selected' : '' }}>Akademik & Stres Ujian</option>
                            <option value="Masalah Pribadi & Keluarga" {{ old('kategori_masalah') == 'Masalah Pribadi & Keluarga' ? 'selected' : '' }}>Masalah Pribadi & Keluarga</option>
                            <option value="Sosial & Pertemanan" {{ old('kategori_masalah') == 'Sosial & Pertemanan' ? 'selected' : '' }}>Sosial & Pertemanan</option>
                            <option value="Lainnya" {{ old('kategori_masalah') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('kategori_masalah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Deskripsi & Kronologi Masalah <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" rows="5" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Ceritakan secara detail apa yang terjadi, waktu kejadian, dan pihak terkait jika ada..." required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3" id="noWaContainer">
                        <label class="form-label fw-bold text-dark">No. WhatsApp Aktif <span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text bg-light text-success"><i class="bi bi-whatsapp"></i></span>
                            <input type="text" name="no_wa" id="inputNoWa" value="{{ old('no_wa', $siswa->no_wa ?? '') }}" class="form-control @error('no_wa') is-invalid @enderror" placeholder="Contoh: 081234567890" required>
                            @error('no_wa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted d-block mt-1">Nomor WhatsApp disimpan ke data siswa agar Guru BK dapat menghubungi Anda untuk tindak lanjut.</small>
                    </div>

                    <!-- Mode Anonim Toggle -->
                    <div class="card p-3 bg-light border-0 rounded-3 mb-4">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="is_anonim" value="1" id="switchAnonim" {{ old('is_anonim') ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold text-dark" for="switchAnonim">
                                <i class="bi bi-incognito me-1 text-secondary"></i> Kirim sebagai Laporan Anonim (Rahasiakan Identitas Saya)
                            </label>
                        </div>
                        <small class="text-muted mt-2 d-block">
                            Jika diaktifkan, nama, NISN, dan nomor WhatsApp Anda tidak akan disimpan di laporan ini. Guru BK hanya menerima informasi kronologi tanpa mengetahui identitas pelapor.
                        </small>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('siswa.laporan.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">Batal</a>
                        <button type="submit" class="btn btn-danger px-5 rounded-pill fw-bold">
                            <i class="bi bi-send-fill me-1"></i> Kirim Laporan Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const switchAnonim = document.getElementById('switchAnonim');
    const noWaContainer = document.getElementById('noWaContainer');
    const inputNoWa = document.getElementById('inputNoWa');

    function toggleNoWa() {
        const isAnon = switchAnonim.checked;
        noWaContainer.style.display = isAnon ? 'none' : 'block';
        inputNoWa.required = !isAnon;
        inputNoWa.disabled = isAnon;
    }

    switchAnonim.addEventListener('change', toggleNoWa);
    toggleNoWa();
});
</script>
@endsection
