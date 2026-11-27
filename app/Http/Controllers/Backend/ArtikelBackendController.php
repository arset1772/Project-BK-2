<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArtikelEdukasi;

class ArtikelBackendController extends Controller
{
    public function index()
    {
        $artikelList = ArtikelEdukasi::latest()->get();
        return view('backend.v_artikel.index', [
            'judul' => 'Kelola Artikel Edukasi BK',
            'artikelList' => $artikelList,
        ]);
    }

    public function create()
    {
        return view('backend.v_artikel.create', [
            'judul' => 'Tulis Artikel Edukasi Baru',
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:100',
            'konten' => 'required|string|min:20',
        ]);

        ArtikelEdukasi::create($validatedData);

        return redirect()->route('backend.artikel.index')->with('success', 'Artikel edukasi berhasil diterbitkan.');
    }

    public function edit(string $id)
    {
        $artikel = ArtikelEdukasi::findOrFail($id);
        return view('backend.v_artikel.edit', [
            'judul' => 'Ubah Artikel: ' . $artikel->judul,
            'artikel' => $artikel,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $artikel = ArtikelEdukasi::findOrFail($id);

        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:100',
            'konten' => 'required|string|min:20',
        ]);

        $artikel->update($validatedData);

        return redirect()->route('backend.artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $artikel = ArtikelEdukasi::findOrFail($id);
        $artikel->delete();
        return redirect()->route('backend.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
