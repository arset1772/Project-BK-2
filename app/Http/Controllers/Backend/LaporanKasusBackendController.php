<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaporanSiswa;

class LaporanKasusBackendController extends Controller
{
    public function index()
    {
        $laporanList = LaporanSiswa::with('siswa')->latest()->get();

        return view('backend.v_laporan_kasus.index', [
            'judul' => 'Monitoring Laporan Kasus Siswa',
            'laporanList' => $laporanList,
        ]);
    }

    public function show(string $id)
    {
        $laporan = LaporanSiswa::with('siswa')->findOrFail($id);
        return view('backend.v_laporan_kasus.show', [
            'judul' => 'Detail Laporan Kasus #' . $laporan->id,
            'laporan' => $laporan,
        ]);
    }

    public function updateStatus(Request $request, string $id)
    {
        $laporan = LaporanSiswa::findOrFail($id);
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai',
        ]);

        $laporan->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Status laporan berhasil diperbarui menjadi ' . strtoupper($request->status) . '.');
    }

    public function destroy(string $id)
    {
        $laporan = LaporanSiswa::findOrFail($id);
        $laporan->delete();
        return redirect()->route('backend.laporan-kasus.index')->with('success', 'Data laporan kasus berhasil dihapus.');
    }
}
