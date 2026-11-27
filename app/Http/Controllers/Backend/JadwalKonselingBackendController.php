<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\JadwalKonseling;
use App\Models\Siswa;

class JadwalKonselingBackendController extends Controller
{
    public function index()
    {
        $jadwalList = JadwalKonseling::with(['siswa', 'guruBk', 'logbook'])->latest()->get();

        return view('backend.v_jadwal.index', [
            'judul' => 'Manajemen Jadwal Konseling',
            'jadwalList' => $jadwalList,
        ]);
    }

    public function create()
    {
        $siswaList = Siswa::orderBy('nama_lengkap', 'asc')->get();
        return view('backend.v_jadwal.create', [
            'judul' => 'Buat Jadwal Konseling Baru',
            'siswaList' => $siswaList,
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tanggal_sesi' => 'required|date',
            'jam_sesi' => 'required|string|max:20',
            'catatan' => 'nullable|string|max:500',
        ]);

        JadwalKonseling::create([
            'siswa_id' => $validatedData['siswa_id'],
            'guru_bk_id' => Auth::guard('guru_bk')->id(),
            'tanggal_sesi' => $validatedData['tanggal_sesi'],
            'jam_sesi' => $validatedData['jam_sesi'],
            'pengaju' => 'guru',
            'catatan' => $validatedData['catatan'],
            'status' => 'disetujui',
        ]);

        return redirect()->route('backend.jadwal.index')->with('success', 'Jadwal sesi konseling berhasil dibuat.');
    }

    public function updateStatus(Request $request, string $id)
    {
        $jadwal = JadwalKonseling::findOrFail($id);
        $request->validate([
            'status' => 'required|in:diajukan,disetujui,selesai,ditolak',
        ]);

        $jadwal->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Status jadwal berhasil diubah menjadi ' . strtoupper($request->status) . '.');
    }

    public function destroy(string $id)
    {
        $jadwal = JadwalKonseling::findOrFail($id);
        $jadwal->delete();
        return redirect()->route('backend.jadwal.index')->with('success', 'Jadwal konseling berhasil dihapus.');
    }
}
