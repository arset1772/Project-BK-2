@extends('v_layouts.app_guru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom bg-white p-4 p-md-5">
            <div class="border-bottom pb-3 mb-4">
                <h4 class="fw-bold text-dark mb-1">Tulis Artikel Edukasi Baru</h4>
                <p class="text-muted small mb-0">Bagikan wawasan dan informasi positif kepada seluruh siswa di portal BK.</p>
            </div>

            <form action="{{ route('backend.artikel.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Judul Artikel <span class="text-danger">*</span></label>
                    <input type="text" name="judul" value="{{ old('judul') }}" class="form-control @error('judul') is-invalid @enderror" placeholder="Contoh: Mengatasi Kejenuhan Belajar dan Menemukan Potensi Diri" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Nama Penulis <span class="text-danger">*</span></label>
                    <input type="text" name="penulis" value="{{ old('penulis', Auth::guard('guru_bk')->user()->nama) }}" class="form-control @error('penulis') is-invalid @enderror" required>
                    @error('penulis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-dark">Konten / Isi Artikel <span class="text-danger">*</span></label>
                    <textarea name="konten" rows="8" class="form-control @error('konten') is-invalid @enderror" placeholder="Tuliskan isi artikel edukasi di sini..." required>{{ old('konten') }}</textarea>
                    @error('konten')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('backend.artikel.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">Batal</a>
                    <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold">
                        <i class="bi bi-send-check me-1"></i> Terbitkan Artikel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
