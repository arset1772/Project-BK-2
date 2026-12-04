<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LaporanSiswa;
use App\Models\Siswa;

class LaporanSiswaController extends Controller
{
    public function index()
    {
        $siswa = Auth::guard('siswa')->user();
        $laporanList = LaporanSiswa::where('siswa_id', $siswa->id)->latest()->get();

        return view('siswa.v_laporan.index', [
            'judul' => 'Laporan Pengaduan & Kasus',
            'laporanList' => $laporanList,
        ]);
    }

    public function create()
    {
        return view('siswa.v_laporan.create', [
            'judul' => 'Kirim Laporan Kasus / Pengaduan',
            'siswa' => Auth::guard('siswa')->user(),
        ]);
    }

    public function store(Request $request)
    {
        $isAnonim = $request->boolean('is_anonim');

        $validatedData = $request->validate([
            'kategori_masalah' => 'required|string|max:100',
            'deskripsi' => 'required|string|min:10',
            'no_wa' => $isAnonim ? 'nullable|string|max:20' : 'required|string|min:9|max:20|regex:/^[0-9+\-\s]+$/',
        ], [
            'kategori_masalah.required' => 'Pilih kategori masalah yang sesuai.',
            'deskripsi.required' => 'Jelaskan kronologi atau deskripsi masalah Anda.',
            'deskripsi.min' => 'Deskripsi minimal 10 karakter.',
            'no_wa.required' => 'Nomor WhatsApp aktif wajib diisi agar Guru BK dapat menindaklanjuti laporan.',
            'no_wa.min' => 'Nomor WhatsApp minimal 9 digit.',
            'no_wa.max' => 'Nomor WhatsApp maksimal 20 karakter.',
            'no_wa.regex' => 'Format nomor WhatsApp hanya boleh berisi angka, spasi, +, atau -.',
        ]);

        $siswa = Auth::guard('siswa')->user();

        if (!$isAnonim && $siswa instanceof Siswa && !empty($validatedData['no_wa'])) {
            $siswa->update([
                'no_wa' => trim($validatedData['no_wa']),
            ]);
        }

        LaporanSiswa::create([
            'siswa_id' => $isAnonim ? null : Auth::guard('siswa')->id(),
            'is_anonim' => $isAnonim,
            'kategori_masalah' => $validatedData['kategori_masalah'],
            'deskripsi' => $validatedData['deskripsi'],
            'status' => 'menunggu',
        ]);

        $pesan = $isAnonim 
            ? 'Laporan berhasil dikirim dalam Mode Anonim. Identitas Anda dirahasiakan sepenuhnya.'
            : 'Laporan pengaduan berhasil dikirim ke Guru BK.';

        return redirect()->route('siswa.laporan.index')->with('success', $pesan);
    }
}
