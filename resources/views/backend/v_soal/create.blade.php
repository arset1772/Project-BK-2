@extends('v_layouts.app_guru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card card-custom bg-white p-4 p-md-5">
            <div class="border-bottom pb-3 mb-4">
                <h4 class="fw-bold text-dark mb-1">Tambah Soal Kuesioner Baru</h4>
                <p class="text-muted small mb-0">Setiap soal harus menyediakan 5 opsi pilihan (A sampai E) mewakili 5 bidang kategori.</p>
            </div>

            <form action="{{ route('backend.soal.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label fw-bold text-dark">Kalimat Pertanyaan <span class="text-danger">*</span></label>
                    <textarea name="pertanyaan" rows="3" class="form-control @error('pertanyaan') is-invalid @enderror" placeholder="Tuliskan pertanyaan kuesioner..." required>{{ old('pertanyaan') }}</textarea>
                    @error('pertanyaan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @php
                    $opsiList = [
                        ['kode' => 'a', 'label' => 'Opsi A', 'def_kat' => 'IT'],
                        ['kode' => 'b', 'label' => 'Opsi B', 'def_kat' => 'BISNIS'],
                        ['kode' => 'c', 'label' => 'Opsi C', 'def_kat' => 'KESEHATAN'],
                        ['kode' => 'd', 'label' => 'Opsi D', 'def_kat' => 'SOSIAL'],
                        ['kode' => 'e', 'label' => 'Opsi E', 'def_kat' => 'DESAIN'],
                    ];
                @endphp

                @foreach($opsiList as $op)
                <div class="card p-3 bg-light border-0 rounded-3 mb-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-8">
                            <label class="form-label fw-bold text-dark mb-1">{{ $op['label'] }} <span class="text-danger">*</span></label>
                            <input type="text" name="opsi_{{ $op['kode'] }}" value="{{ old('opsi_' . $op['kode']) }}" class="form-control" placeholder="Teks jawaban opsi {{ strtoupper($op['kode']) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark mb-1">Kategori Jurusan</label>
                            <select name="kategori_{{ $op['kode'] }}" class="form-select">
                                <option value="IT" {{ old('kategori_' . $op['kode'], $op['def_kat']) == 'IT' ? 'selected' : '' }}>Teknik & IT (IT)</option>
                                <option value="BISNIS" {{ old('kategori_' . $op['kode'], $op['def_kat']) == 'BISNIS' ? 'selected' : '' }}>Bisnis & Manajemen (BISNIS)</option>
                                <option value="KESEHATAN" {{ old('kategori_' . $op['kode'], $op['def_kat']) == 'KESEHATAN' ? 'selected' : '' }}>Kesehatan & Kedokteran (KESEHATAN)</option>
                                <option value="SOSIAL" {{ old('kategori_' . $op['kode'], $op['def_kat']) == 'SOSIAL' ? 'selected' : '' }}>Psikologi & Sosial (SOSIAL)</option>
                                <option value="DESAIN" {{ old('kategori_' . $op['kode'], $op['def_kat']) == 'DESAIN' ? 'selected' : '' }}>Seni & Desain (DESAIN)</option>
                            </select>
                        </div>
                    </div>
                </div>
                @endforeach

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('backend.soal.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">Batal</a>
                    <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold">
                        <i class="bi bi-save me-1"></i> Simpan Soal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
