@extends('v_layouts.app_siswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <a href="{{ route('siswa.edukasi.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill mb-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Artikel
        </a>

        <article class="card card-custom bg-white p-4 p-md-5">
            <span class="badge bg-primary bg-opacity-10 text-primary w-auto align-self-start px-3 py-2 rounded-pill fw-bold mb-3">
                <i class="bi bi-journal-bookmark-fill me-1"></i> Artikel Bimbingan Konseling
            </span>
            <h2 class="fw-bold text-dark mb-3">{{ $artikel->judul }}</h2>
            <div class="d-flex align-items-center gap-3 text-muted small pb-3 mb-4 border-bottom">
                <span><i class="bi bi-person-fill text-primary"></i> Penulis: <strong>{{ $artikel->penulis }}</strong></span>
                <span><i class="bi bi-clock-fill text-secondary"></i> {{ $artikel->created_at->translatedFormat('d F Y') }}</span>
            </div>

            <div class="content-body text-secondary fs-6" style="line-height: 1.9; white-space: pre-line;">
                {{ $artikel->konten }}
            </div>
        </article>
    </div>
</div>
@endsection
