@extends('v_layouts.app_guru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card card-custom bg-white p-4 p-md-5">
            <div class="border-bottom pb-3 mb-4">
                <h4 class="fw-bold text-dark mb-1">Ubah Soal Kuesioner #{{ $soal->id }}</h4>
                <p class="text-muted small mb-0">Perbarui teks pertanyaan atau opsi kategori jurusan.</p>
            </div>

            <form action="{{ route('backend.soal.update', $soal->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="form-label fw-bold text-dark">Kalimat Pertanyaan <span class="text-danger">*</span></label>
                    <textarea name="pertanyaan" rows="3" class="form-control @error('pertanyaan') is-invalid @enderror" required>{{ old('pertanyaan', $soal->pertanyaan) }}</textarea>
                    @error('pertanyaan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @php
                    $opsiMap = [];
                    foreach($soal->opsi_jawaban as $op) {
                        $opsiMap[strtolower($op['kode'])] = $op;
                    }
                @endphp

                @foreach(['a', 'b', 'c', 'd', 'e'] as $k)
                @php
                    $currentTeks = $opsiMap[$k]['teks'] ?? '';
                    $currentKat = $opsiMap[$k]['kategori'] ?? 'IT';
                @endphp
                <div class="card p-3 bg-light border-0 rounded-3 mb-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-8">
                            <label class="form-label fw-bold text-dark mb-1">Opsi {{ strtoupper($k) }} <span class="text-danger">*</span></label>
                            <input type="text" name="opsi_{{ $k }}" value="{{ old('opsi_' . $k, $currentTeks) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark mb-1">Kategori Jurusan</label>
                            <select name="kategori_{{ $k }}" class="form-select">
                                <option value="IT" {{ old('kategori_' . $k, $currentKat) == 'IT' ? 'selected' : '' }}>Teknik & IT (IT)</option>
                                <option value="BISNIS" {{ old('kategori_' . $k, $currentKat) == 'BISNIS' ? 'selected' : '' }}>Bisnis & Manajemen (BISNIS)</option>
                                <option value="KESEHATAN" {{ old('kategori_' . $k, $currentKat) == 'KESEHATAN' ? 'selected' : '' }}>Kesehatan & Kedokteran (KESEHATAN)</option>
                                <option value="SOSIAL" {{ old('kategori_' . $k, $currentKat) == 'SOSIAL' ? 'selected' : '' }}>Psikologi & Sosial (SOSIAL)</option>
                                <option value="DESAIN" {{ old('kategori_' . $k, $currentKat) == 'DESAIN' ? 'selected' : '' }}>Seni & Desain (DESAIN)</option>
                            </select>
                        </div>
                    </div>
                </div>
                @endforeach

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('backend.soal.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">Batal</a>
                    <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold">
                        <i class="bi bi-save me-1"></i> Perbarui Soal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
