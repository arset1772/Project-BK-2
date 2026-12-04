<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\ArtikelEdukasi;
use App\Models\Siswa;

class BerandaSiswaController extends Controller
{
    public function index()
    {
        /** @var Siswa $siswa */
        $siswa = Auth::guard('siswa')->user();
        $tesTerakhir = $siswa->hasilTes()->latest()->first();
        $jumlahLaporan = $siswa->laporan()->count();
        $jadwalTerdekat = $siswa->jadwalKonseling()
            ->whereIn('status', ['diajukan', 'disetujui'])
            ->orderBy('tanggal_sesi', 'asc')
            ->first();
        $artikelList = ArtikelEdukasi::latest()->take(3)->get();

        return view('siswa.v_beranda.index', [
            'judul' => 'Beranda Siswa',
            'siswa' => $siswa,
            'tesTerakhir' => $tesTerakhir,
            'jumlahLaporan' => $jumlahLaporan,
            'jadwalTerdekat' => $jadwalTerdekat,
            'artikelList' => $artikelList,
        ]);
    }
}
