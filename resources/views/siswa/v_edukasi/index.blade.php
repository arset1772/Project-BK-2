@extends('v_layouts.app_siswa')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold text-dark mb-1"><i class="bi bi-book-half me-2 text-primary"></i> Pusat Edukasi & Artikel BK</h4>
    <p class="text-muted small">Kumpulan artikel bermanfaat seputar kesehatan mental, tips belajar, dan persiapan karir masa depan.</p>
</div>

<div class="row g-4">
    @forelse($artikelList as $item)
    <div class="col-md-6 col-lg-4">
        <div class="card card-custom bg-white h-100">
            <div class="card-body p-4 d-flex flex-column">
                <span class="badge bg-primary bg-opacity-10 text-primary w-auto align-self-start mb-2 px-3 py-1 rounded-pill">Edukasi BK</span>
                <h5 class="fw-bold text-dark mb-2">{{ $item->judul }}</h5>
                <p class="text-muted small mb-4 flex-grow-1" style="line-height: 1.6;">{{ Str::limit($item->konten, 140) }}</p>
                <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
                    <small class="text-muted"><i class="bi bi-person me-1"></i> {{ $item->penulis }}</small>
                    <a href="{{ route('siswa.edukasi.show', $item->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">Baca Artikel</a>
                </div>
            </div>
        </div>
    @empty
    <div class="col-12">
        <div class="alert alert-light border text-center py-5 rounded-3 text-muted">Belum ada artikel edukasi yang dipublikasikan.</div>
    </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $artikelList->links('pagination::bootstrap-5') }}
</div>
@endsection
