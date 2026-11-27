<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaporanSiswa;
use App\Models\HasilTesSiswa;

class LaporanRekapBackendController extends Controller
{
    public function index()
    {
        return view('backend.v_laporan.index', [
            'judul' => 'Rekapitulasi & Cetak Laporan',
        ]);
    }

    public function cetakKasus(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ]);

        $tglAwal = $request->tanggal_awal;
        $tglAkhir = $request->tanggal_akhir;

        $laporanList = LaporanSiswa::with('siswa')
            ->whereDate('created_at', '>=', $tglAwal)
            ->whereDate('created_at', '<=', $tglAkhir)
            ->orderBy('created_at', 'asc')
            ->get();

        return view('backend.v_laporan.cetak_kasus', [
            'judul' => 'Laporan Rekap Kasus Pengaduan Siswa',
            'laporanList' => $laporanList,
            'tglAwal' => $tglAwal,
            'tglAkhir' => $tglAkhir,
            'namaGuru' => auth('guru_bk')->user()?->nama ?? 'Ibu Ratna, M.Psi',
        ]);
    }

    public function cetakTes(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ]);

        $tglAwal = $request->tanggal_awal;
        $tglAkhir = $request->tanggal_akhir;

        $hasilList = HasilTesSiswa::with('siswa')
            ->whereDate('created_at', '>=', $tglAwal)
            ->whereDate('created_at', '<=', $tglAkhir)
            ->orderBy('created_at', 'asc')
            ->get();

        return view('backend.v_laporan.cetak_tes', [
            'judul' => 'Laporan Rekap Hasil Tes Bakat & Minat Kuliah',
            'hasilList' => $hasilList,
            'tglAwal' => $tglAwal,
            'tglAkhir' => $tglAkhir,
            'namaGuru' => auth('guru_bk')->user()?->nama ?? 'Ibu Ratna, M.Psi',
        ]);
    }
}
