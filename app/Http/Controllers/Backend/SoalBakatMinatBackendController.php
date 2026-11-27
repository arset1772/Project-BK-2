<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PertanyaanBakatMinat;

class SoalBakatMinatBackendController extends Controller
{
    public function index()
    {
        $soalList = PertanyaanBakatMinat::orderBy('id', 'asc')->get();
        return view('backend.v_soal.index', [
            'judul' => 'Bank Soal Tes Bakat & Minat',
            'soalList' => $soalList,
        ]);
    }

    public function create()
    {
        return view('backend.v_soal.create', [
            'judul' => 'Tambah Soal Kuesioner',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'pertanyaan' => 'required|string|min:5',
            'opsi_a' => 'required|string',
            'kategori_a' => 'required|string',
            'opsi_b' => 'required|string',
            'kategori_b' => 'required|string',
            'opsi_c' => 'required|string',
            'kategori_c' => 'required|string',
            'opsi_d' => 'required|string',
            'kategori_d' => 'required|string',
            'opsi_e' => 'required|string',
            'kategori_e' => 'required|string',
        ]);

        $opsi = [
            ['kode' => 'A', 'teks' => $request->opsi_a, 'kategori' => $request->kategori_a],
            ['kode' => 'B', 'teks' => $request->opsi_b, 'kategori' => $request->kategori_b],
            ['kode' => 'C', 'teks' => $request->opsi_c, 'kategori' => $request->kategori_c],
            ['kode' => 'D', 'teks' => $request->opsi_d, 'kategori' => $request->kategori_d],
            ['kode' => 'E', 'teks' => $request->opsi_e, 'kategori' => $request->kategori_e],
        ];

        PertanyaanBakatMinat::create([
            'pertanyaan' => $request->pertanyaan,
            'opsi_jawaban' => $opsi,
        ]);

        return redirect()->route('backend.soal.index')->with('success', 'Soal tes berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $soal = PertanyaanBakatMinat::findOrFail($id);
        return view('backend.v_soal.edit', [
            'judul' => 'Ubah Soal Tes #' . $soal->id,
            'soal' => $soal,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $soal = PertanyaanBakatMinat::findOrFail($id);

        $request->validate([
            'pertanyaan' => 'required|string|min:5',
            'opsi_a' => 'required|string',
            'kategori_a' => 'required|string',
            'opsi_b' => 'required|string',
            'kategori_b' => 'required|string',
            'opsi_c' => 'required|string',
            'kategori_c' => 'required|string',
            'opsi_d' => 'required|string',
            'kategori_d' => 'required|string',
            'opsi_e' => 'required|string',
            'kategori_e' => 'required|string',
        ]);

        $opsi = [
            ['kode' => 'A', 'teks' => $request->opsi_a, 'kategori' => $request->kategori_a],
            ['kode' => 'B', 'teks' => $request->opsi_b, 'kategori' => $request->kategori_b],
            ['kode' => 'C', 'teks' => $request->opsi_c, 'kategori' => $request->kategori_c],
            ['kode' => 'D', 'teks' => $request->opsi_d, 'kategori' => $request->kategori_d],
            ['kode' => 'E', 'teks' => $request->opsi_e, 'kategori' => $request->kategori_e],
        ];

        $soal->update([
            'pertanyaan' => $request->pertanyaan,
            'opsi_jawaban' => $opsi,
        ]);

        return redirect()->route('backend.soal.index')->with('success', 'Soal tes berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $soal = PertanyaanBakatMinat::findOrFail($id);
        $soal->delete();
        return redirect()->route('backend.soal.index')->with('success', 'Soal berhasil dihapus.');
    }
}
