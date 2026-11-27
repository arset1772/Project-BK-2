@extends('v_layouts.app_guru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-1"><i class="bi bi-card-checklist text-primary me-2"></i> Bank Soal Tes Bakat & Minat</h4>
        <p class="text-muted small mb-0">Kelola 10 pertanyaan kuesioner dan pembobotan kategori jurusan.</p>
    </div>
    <a href="{{ route('backend.soal.create') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah Soal Baru
    </a>
</div>

<div class="card card-custom bg-white">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 60px;">No</th>
                        <th>Pertanyaan</th>
                        <th>Rincian 5 Opsi & Kategori Jurusan</th>
                        <th class="text-center" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($soalList as $index => $row)
                    <tr>
                        <td class="ps-4 fw-bold text-muted">{{ $index + 1 }}</td>
                        <td>
                            <strong class="text-dark">{{ $row->pertanyaan }}</strong>
                        </td>
                        <td>
                            <ul class="list-unstyled mb-0 small">
                                @foreach($row->opsi_jawaban as $opsi)
                                    <li>
                                        <strong class="text-primary">{{ $opsi['kode'] }}.</strong> {{ Str::limit($opsi['teks'], 45) }}
                                        <span class="badge bg-secondary py-0 px-2">{{ $opsi['kategori'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('backend.soal.edit', $row->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('backend.soal.destroy', $row->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-1 show_confirm" data-konf-delete="Soal No. {{ $index + 1 }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">Bank soal masih kosong.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
