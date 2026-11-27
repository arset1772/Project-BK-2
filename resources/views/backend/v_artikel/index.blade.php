@extends('v_layouts.app_guru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-1"><i class="bi bi-journal-richtext text-primary me-2"></i> Kelola Artikel Edukasi BK</h4>
        <p class="text-muted small mb-0">Publikasikan konten bimbingan, tips belajar, dan kesehatan mental untuk siswa.</p>
    </div>
    <a href="{{ route('backend.artikel.create') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm">
        <i class="bi bi-pencil-square me-1"></i> Tulis Artikel Baru
    </a>
</div>

<div class="card card-custom bg-white">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 60px;">No</th>
                        <th>Judul Artikel</th>
                        <th>Penulis</th>
                        <th>Tanggal Terbit</th>
                        <th class="text-center" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($artikelList as $index => $row)
                    <tr>
                        <td class="ps-4 fw-bold text-muted">{{ $index + 1 }}</td>
                        <td><strong class="text-dark">{{ $row->judul }}</strong></td>
                        <td><i class="bi bi-person me-1 text-muted"></i> {{ $row->penulis }}</td>
                        <td>{{ $row->created_at->translatedFormat('d F Y') }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('backend.artikel.edit', $row->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('backend.artikel.destroy', $row->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-1 show_confirm" data-konf-delete="Artikel {{ $row->judul }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Belum ada artikel yang diterbitkan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
