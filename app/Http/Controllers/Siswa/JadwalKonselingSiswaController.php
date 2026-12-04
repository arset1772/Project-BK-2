<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\JadwalKonseling;
use App\Models\GuruBk;
use App\Models\Siswa;

class JadwalKonselingSiswaController extends Controller
{
    public function index()
    {
        /** @var Siswa $siswa */
        $siswa = Auth::guard('siswa')->user();
        $jadwalList = $siswa->jadwalKonseling()->with('guruBk')->latest()->get();

        return view('siswa.v_jadwal.index', [
            'judul' => 'Jadwal Konseling Saya',
            'jadwalList' => $jadwalList,
        ]);
    }

    public function create()
    {
        $guruList = GuruBk::all();
        return view('siswa.v_jadwal.create', [
            'judul' => 'Booking Jadwal Konseling Mandiri',
            'guruList' => $guruList,
            'siswa' => Auth::guard('siswa')->user(),
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'guru_bk_id' => 'required|exists:guru_bks,id',
            'tanggal_sesi' => 'required|date|after_or_equal:today',
            'jam_sesi' => 'required|string|max:20',
            'no_wa' => 'required|string|min:9|max:20|regex:/^[0-9+\-\s]+$/',
            'catatan' => 'nullable|string|max:500',
        ], [
            'guru_bk_id.required' => 'Pilih Guru BK pembimbing.',
            'tanggal_sesi.required' => 'Tanggal sesi konseling wajib diisi.',
            'tanggal_sesi.after_or_equal' => 'Tanggal sesi tidak boleh pada masa lalu.',
            'jam_sesi.required' => 'Jam sesi konseling wajib dipilih.',
            'no_wa.required' => 'Nomor WhatsApp aktif wajib diisi untuk konfirmasi jadwal.',
            'no_wa.min' => 'Nomor WhatsApp minimal 9 digit.',
            'no_wa.max' => 'Nomor WhatsApp maksimal 20 karakter.',
            'no_wa.regex' => 'Format nomor WhatsApp hanya boleh berisi angka, spasi, +, atau -.',
        ]);

        $siswa = Auth::guard('siswa')->user();
        if ($siswa instanceof Siswa) {
            $siswa->update([
                'no_wa' => trim($validatedData['no_wa']),
            ]);
        }

        JadwalKonseling::create([
            'siswa_id' => Auth::guard('siswa')->id(),
            'guru_bk_id' => $validatedData['guru_bk_id'],
            'tanggal_sesi' => $validatedData['tanggal_sesi'],
            'jam_sesi' => $validatedData['jam_sesi'],
            'pengaju' => 'siswa',
            'catatan' => $validatedData['catatan'],
            'status' => 'diajukan',
        ]);

        return redirect()->route('siswa.jadwal.index')->with('success', 'Pengajuan jadwal konseling berhasil dikirim. Menunggu persetujuan Guru BK.');
    }
}
