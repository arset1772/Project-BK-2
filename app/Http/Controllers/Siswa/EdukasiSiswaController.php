<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\ArtikelEdukasi;

class EdukasiSiswaController extends Controller
{
    public function index()
    {
        $artikelList = ArtikelEdukasi::latest()->paginate(6);
        return view('siswa.v_edukasi.index', [
            'judul' => 'Pusat Edukasi & Artikel BK',
            'artikelList' => $artikelList,
        ]);
    }

    public function show(string $id)
    {
        $artikel = ArtikelEdukasi::findOrFail($id);
        return view('siswa.v_edukasi.show', [
            'judul' => $artikel->judul,
            'artikel' => $artikel,
        ]);
    }
}
