<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HasilTesSiswa;

class HasilTesBackendController extends Controller
{
    public function index(Request $request)
    {
        $query = HasilTesSiswa::with('siswa')->latest();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->whereHas('siswa', function ($q) use ($cari) {
                $q->where('nama_lengkap', 'like', "%{$cari}%")
                  ->orWhere('nisn', 'like', "%{$cari}%")
                  ->orWhere('kelas', 'like', "%{$cari}%");
            })->orWhere('rekomendasi_jurusan', 'like', "%{$cari}%");
        }

        $hasilList = $query->paginate(10)->withQueryString();

        return view('backend.v_hasil_tes.index', [
            'judul' => 'Hasil Evaluasi Bakat & Minat Siswa',
            'hasilList' => $hasilList,
            'cari' => $request->cari,
        ]);
    }

    public function show(string $id)
    {
        $hasil = HasilTesSiswa::with('siswa')->findOrFail($id);

        return view('backend.v_hasil_tes.show', [
            'judul' => 'Detail Hasil Tes - ' . ($hasil->siswa->nama_lengkap ?? 'Siswa'),
            'hasil' => $hasil,
        ]);
    }

    public function cetakSiswa(string $id)
    {
        $hasil = HasilTesSiswa::with('siswa')->findOrFail($id);

        return view('backend.v_hasil_tes.cetak', [
            'judul' => 'Cetak Hasil Evaluasi Minat Bakat - ' . ($hasil->siswa->nama_lengkap ?? 'Siswa'),
            'hasil' => $hasil,
        ]);
    }

    public function destroy(string $id)
    {
        $hasil = HasilTesSiswa::findOrFail($id);
        $namaSiswa = $hasil->siswa->nama_lengkap ?? 'Siswa';
        $hasil->delete();

        return redirect()->route('backend.hasil-tes.index')
            ->with('success', 'Data hasil evaluasi tes milik ' . $namaSiswa . ' berhasil dihapus.');
    }
}
