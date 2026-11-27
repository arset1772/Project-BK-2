<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\LaporanSiswa;
use App\Models\JadwalKonseling;
use App\Models\Siswa;
use App\Models\HasilTesSiswa;

class BerandaBackendController extends Controller
{
    public function index()
    {
        $totalLaporan = LaporanSiswa::count();
        $totalLaporanMenunggu = LaporanSiswa::where('status', 'menunggu')->count();
        $jadwalAktif = JadwalKonseling::whereIn('status', ['diajukan', 'disetujui'])->count();
        $totalSiswa = Siswa::count();
        $totalHasilTes = HasilTesSiswa::count();

        $laporanTerbaru = LaporanSiswa::with('siswa')->latest()->take(5)->get();
        $jadwalMendatang = JadwalKonseling::with('siswa')
            ->whereIn('status', ['diajukan', 'disetujui'])
            ->orderBy('tanggal_sesi', 'asc')
            ->take(5)
            ->get();

        return view('backend.v_beranda.index', [
            'judul' => 'Dashboard Guru BK',
            'totalLaporan' => $totalLaporan,
            'totalLaporanMenunggu' => $totalLaporanMenunggu,
            'jadwalAktif' => $jadwalAktif,
            'totalSiswa' => $totalSiswa,
            'totalHasilTes' => $totalHasilTes,
            'laporanTerbaru' => $laporanTerbaru,
            'jadwalMendatang' => $jadwalMendatang,
        ]);
    }
}
