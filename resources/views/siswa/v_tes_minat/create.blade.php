@extends('v_layouts.app_siswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card card-custom bg-white mb-4 border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <div class="border-bottom pb-4 mb-4">
                    <span class="badge bg-primary px-3 py-2 rounded-pill fw-semibold mb-2">Kuesioner 10 Pertanyaan</span>
                    <h3 class="fw-bold text-dark">Kuesioner Pemetaan Bakat & Minat Kuliah</h3>
                    <p class="text-muted mb-0">Pilihlah salah satu jawaban yang <strong>paling mencerminkan diri Anda</strong> secara jujur. Tidak ada jawaban salah dalam tes ini.</p>
                </div>

                @if($errors->any())
                <div class="alert alert-danger rounded-3 mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Mohon lengkapi seluruh 10 pertanyaan sebelum mengirim jawaban!
                </div>
                @endif

                <form action="{{ route('siswa.tes-minat.store') }}" method="POST">
                    @csrf
                    
                    @foreach($soalList as $index => $soal)
                    <div class="card border mb-4 rounded-3 p-3 p-md-4 bg-light">
                        <div class="d-flex gap-3 align-items-start mb-3">
                            <span class="badge bg-primary rounded-circle p-2 fs-6" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                                {{ $index + 1 }}
                            </span>
                            <h5 class="fw-bold text-dark mb-0 pt-1">{{ $soal->pertanyaan }}</h5>
                        </div>

                        <div class="ms-md-5">
                            @foreach($soal->opsi_jawaban as $opsi)
                            <div class="form-check p-3 mb-2 bg-white rounded-3 border">
                                <input class="form-check-input ms-0 me-3" type="radio" 
                                    name="jawaban[{{ $soal->id }}]" 
                                    id="soal_{{ $soal->id }}_{{ $opsi['kode'] }}" 
                                    value="{{ $opsi['kode'] }}" 
                                    {{ old("jawaban.{$soal->id}") == $opsi['kode'] ? 'checked' : '' }} required>
                                <label class="form-check-label text-dark fw-medium w-100" for="soal_{{ $soal->id }}_{{ $opsi['kode'] }}">
                                    <strong class="text-primary me-1">{{ $opsi['kode'] }}.</strong> {{ $opsi['teks'] }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="{{ route('siswa.tes-minat.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill">Batal</a>
                        <button type="submit" class="btn btn-primary px-5 py-2 fw-bold rounded-pill shadow">
                            <i class="bi bi-send-check me-2"></i> Submit & Analisis Hasil Tes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
