<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;

class SiswaBackendController extends Controller
{
    public function index()
    {
        $siswaList = Siswa::latest()->get();
        return view('backend.v_siswa.index', [
            'judul' => 'Kelola Data Siswa',
            'siswaList' => $siswaList,
        ]);
    }

    public function create()
    {
        return view('backend.v_siswa.create', [
            'judul' => 'Tambah Data Siswa',
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nisn' => 'required|string|max:20|unique:siswas,nisn',
            'nama_lengkap' => 'required|string|max:100',
            'kelas' => 'required|string|max:30',
            'password_pin' => 'required|string|min:4|max:20',
            'no_wa' => 'nullable|string|max:20',
        ], [
            'nisn.unique' => 'NISN tersebut sudah terdaftar.',
            'password_pin.min' => 'PIN minimal 4 karakter.',
        ]);

        $validatedData['password_pin'] = Hash::make($validatedData['password_pin']);

        Siswa::create($validatedData);

        return redirect()->route('backend.siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $siswa = Siswa::with(['hasilTes', 'laporan', 'jadwalKonseling'])->findOrFail($id);
        return view('backend.v_siswa.show', [
            'judul' => 'Profil Siswa: ' . $siswa->nama_lengkap,
            'siswa' => $siswa,
        ]);
    }

    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('backend.v_siswa.edit', [
            'judul' => 'Ubah Data Siswa',
            'siswa' => $siswa,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);

        $rules = [
            'nisn' => 'required|string|max:20|unique:siswas,nisn,' . $siswa->id,
            'nama_lengkap' => 'required|string|max:100',
            'kelas' => 'required|string|max:30',
            'no_wa' => 'nullable|string|max:20',
        ];

        if ($request->filled('password_pin')) {
            $rules['password_pin'] = 'min:4|max:20';
        }

        $validatedData = $request->validate($rules);

        if ($request->filled('password_pin')) {
            $validatedData['password_pin'] = Hash::make($request->password_pin);
        } else {
            unset($validatedData['password_pin']);
        }

        $siswa->update($validatedData);

        return redirect()->route('backend.siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return redirect()->route('backend.siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}
