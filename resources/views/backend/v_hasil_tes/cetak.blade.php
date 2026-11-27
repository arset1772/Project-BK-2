@php
    /** @var \App\Models\HasilTesSiswa $hasil */
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul ?? 'Cetak Hasil Tes Siswa' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #000;
            background: #fff;
            padding: 20px;
        }
        .header-kop {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 25px;
        }
        .header-kop h4 {
            margin-bottom: 2px;
            font-weight: 800;
            text-transform: uppercase;
        }
        .header-kop h5 {
            margin-bottom: 4px;
            font-weight: 700;
        }
        .header-kop p {
            margin-bottom: 0;
            font-size: 0.85rem;
        }
        .box-rekomendasi {
            border: 2px solid #000;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            background-color: #f8f9fa;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Tombol Cetak (Tidak ikut tercetak) -->
    <div class="no-print mb-4 d-flex gap-2">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Cetak / Simpan PDF
        </button>
        <button onclick="window.close()" class="btn btn-secondary">
            Tutup
        </button>
    </div>

    <!-- Kop Surat Sekolah -->
    <div class="header-kop">
        <h4>SISTEM BIMBINGAN DAN KONSELING</h4>
        <h5>LEMBAR LAPORAN HASIL EVALUASI BAKAT & MINAT KULIAH</h5>
        <p>Jalan Pendidikan No. 10, Jakarta | Telp: (021) 7891011 | Email: bk@sekolah.sch.id</p>
    </div>

    <!-- Identitas Siswa -->
    <table class="table table-sm table-borderless mb-4" style="width: 100%;">
        <tr>
            <td style="width: 18%;"><strong>Nama Siswa</strong></td>
            <td style="width: 2%;">:</td>
            <td style="width: 35%;">{{ $hasil->siswa->nama_lengkap ?? 'Siswa' }}</td>
            <td style="width: 18%;"><strong>Tanggal Tes</strong></td>
            <td style="width: 2%;">:</td>
            <td style="width: 25%;">{{ $hasil->created_at->translatedFormat('d F Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <td><strong>NISN / NIM</strong></td>
            <td>:</td>
            <td>{{ $hasil->siswa->nisn ?? '-' }}</td>
            <td><strong>Kelas</strong></td>
            <td>:</td>
            <td>{{ $hasil->siswa->kelas ?? '-' }}</td>
        </tr>
    </table>

    <!-- Kotak Rekomendasi Jurusan -->
    <div class="box-rekomendasi">
        <h5 class="fw-bold mb-1 text-uppercase">Rekomendasi Jurusan Utama: {{ $hasil->rekomendasi_jurusan }}</h5>
        <p class="mb-2" style="line-height: 1.6;">{{ $hasil->alasan_kecocokan }}</p>
        <hr class="my-2">
        <small class="fw-bold d-block">Program Studi Perguruan Tinggi yang Disarankan:</small>
        <p class="mb-0 small text-secondary">{{ $hasil->daftar_prodi }}</p>
    </div>

    <!-- Tabel Distribusi Skor -->
    <h6 class="fw-bold mb-2">Distribusi Skor Pilihan Kategori Jurusan:</h6>
    <table class="table table-bordered table-sm mb-4">
        <thead class="table-light">
            <tr>
                <th>Kategori Bidang</th>
                <th class="text-center" style="width: 120px;">Jumlah Jawaban</th>
                <th class="text-center" style="width: 120px;">Persentase</th>
            </tr>
        </thead>
        <tbody>
            @php
                $labels = [
                    'IT' => 'Teknik & Teknologi Informasi',
                    'BISNIS' => 'Bisnis, Ekonomi & Manajemen',
                    'KESEHATAN' => 'Kesehatan & Kedokteran',
                    'SOSIAL' => 'Psikologi, Pendidikan & Sosial',
                    'DESAIN' => 'Seni, Desain & Komunikasi',
                ];
                $skorArr = $hasil->skor_kategori ?? [];
            @endphp
            @foreach($labels as $k => $nama)
            @php
                $s = $skorArr[$k] ?? 0;
            @endphp
            <tr>
                <td>{{ $nama }}</td>
                <td class="text-center">{{ $s }} Soal</td>
                <td class="text-center">{{ ($s / 10) * 100 }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Tanda Tangan -->
    <div class="row mt-5">
        <div class="col-6 text-center">
            <p class="mb-5">Mengetahui,<br>Siswa Peserta Tes</p>
            <p class="fw-bold text-decoration-underline mb-0">{{ $hasil->siswa->nama_lengkap ?? 'Siswa' }}</p>
            <small>NISN: {{ $hasil->siswa->nisn ?? '-' }}</small>
        </div>
        <div class="col-6 text-center">
            <p class="mb-5">Jakarta, {{ now()->translatedFormat('d F Y') }}<br>Konselor Guru BK,</p>
            <p class="fw-bold text-decoration-underline mb-0">Ibu Ratna, M.Psi</p>
            <small>NIP. 19850412 201001 2 015</small>
        </div>
    </div>

    <script>
        window.onload = function() {
            // Auto open print dialog if requested
        }
    </script>
</body>
</html>
