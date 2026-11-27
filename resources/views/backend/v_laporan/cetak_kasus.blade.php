<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #000;
            background: #fff;
            padding: 20px;
        }
        .kop-header {
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
            text-align: center;
        }
        .kop-header h4 { margin: 0; font-weight: bold; text-transform: uppercase; }
        .kop-header h5 { margin: 2px 0; font-weight: bold; }
        .kop-header p { margin: 0; font-size: 13px; color: #333; }
        table th { background-color: #f1f5f9 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

    <!-- Tombol Cetak Manual -->
    <div class="no-print mb-4 p-3 bg-light rounded border d-flex justify-content-between align-items-center">
        <div>
            <strong>Mode Cetak Laporan Kasus Pengaduan</strong>
            <div class="small text-muted">Periode: {{ \Carbon\Carbon::parse($tglAwal)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($tglAkhir)->translatedFormat('d F Y') }}</div>
        </div>
        <button onclick="window.print()" class="btn btn-primary btn-sm px-4 fw-bold">
            Cetak / Simpan PDF
        </button>
    </div>

    <!-- Kop Surat Sekolah -->
    <div class="kop-header">
        <h4>PEMERINTAH DAERAH PROVINSI</h4>
        <h5>DINAS PENDIDIKAN - SISTEM BIMBINGAN DAN KONSELING SEKOLAH</h5>
        <p>Jl. Pendidikan No. 123, Telepon: (021) 88997766 | Email: bk.sekolah@sch.id</p>
    </div>

    <div class="text-center mb-4">
        <h5 class="fw-bold mb-1">REKAPITULASI LAPORAN PENGADUAN SISWA</h5>
        <p class="small text-muted mb-0">Periode: {{ \Carbon\Carbon::parse($tglAwal)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($tglAkhir)->translatedFormat('d F Y') }}</p>
    </div>

    <table class="table table-bordered table-striped align-middle small">
        <thead>
            <tr class="text-center">
                <th style="width: 40px;">No</th>
                <th>Tanggal</th>
                <th>Identitas Pelapor</th>
                <th>Kategori Kasus</th>
                <th>Uraian / Deskripsi Kasus</th>
                <th>Status Penanganan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporanList as $idx => $row)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td>{{ $row->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    @if($row->is_anonim)
                        [Anonim]
                    @else
                        <strong>{{ $row->siswa->nama_lengkap ?? '-' }}</strong><br>
                        <small>Kelas: {{ $row->siswa->kelas ?? '-' }}</small>
                    @endif
                </td>
                <td><strong>{{ $row->kategori_masalah }}</strong></td>
                <td>{{ $row->deskripsi }}</td>
                <td class="text-center text-uppercase fw-bold">{{ $row->status }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-4">Tidak ada data laporan kasus pada periode tanggal ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="row mt-5 pt-3">
        <div class="col-8">
            <small class="text-muted">Total Laporan: {{ $laporanList->count() }} Kasus</small>
        </div>
        <div class="col-4 text-center">
            <p class="mb-1 small">Jakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p class="mb-5 small">Guru Bimbingan Konseling,</p>
            <strong class="d-block text-decoration-underline">{{ $namaGuru ?? 'Ibu Ratna, M.Psi' }}</strong>
            <small class="text-muted">NIP. 19850712 201001 2 021</small>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
