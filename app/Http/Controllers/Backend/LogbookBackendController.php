<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LogbookKonseling;
use App\Models\JadwalKonseling;

class LogbookBackendController extends Controller
{
    public function create(string $jadwal_id)
    {
        $jadwal = JadwalKonseling::with('siswa')->findOrFail($jadwal_id);

        return view('backend.v_logbook.create', [
            'judul' => 'Catat Logbook Konseling Rahasia',
            'jadwal' => $jadwal,
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'jadwal_konseling_id' => 'required|exists:jadwal_konselings,id',
            'catatan_rahasia_guru' => 'required|string|min:10',
            'tindak_lanjut' => 'nullable|string',
        ], [
            'catatan_rahasia_guru.required' => 'Catatan konseling rahasia wajib diisi.',
        ]);

        $jadwal = JadwalKonseling::findOrFail($validatedData['jadwal_konseling_id']);

        LogbookKonseling::updateOrCreate(
            ['jadwal_konseling_id' => $jadwal->id],
            [
                'guru_bk_id' => Auth::guard('guru_bk')->id(),
                'catatan_rahasia_guru' => $validatedData['catatan_rahasia_guru'],
                'tindak_lanjut' => $validatedData['tindak_lanjut'],
            ]
        );

        $jadwal->update(['status' => 'selesai']);

        return redirect()->route('backend.jadwal.index')->with('success', 'Logbook konseling rahasia berhasil disimpan & status sesi ditandai SELESAI.');
    }

    public function show(string $id)
    {
        $logbook = LogbookKonseling::with(['jadwalKonseling.siswa', 'guruBk'])->findOrFail($id);

        return view('backend.v_logbook.show', [
            'judul' => 'Detail Logbook Rahasia Konseling',
            'logbook' => $logbook,
        ]);
    }
}
