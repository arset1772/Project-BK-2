<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;
use App\Models\GuruBk;

class LoginController extends Controller
{
    public function showLoginSiswa()
    {
        if (Auth::guard('siswa')->check()) {
            return redirect()->route('siswa.beranda');
        }
        return view('v_auth.login_siswa', [
            'judul' => 'Masuk ke Sistem - Bimbingan Konseling'
        ]);
    }

    public function loginSiswa(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'nisn' => 'required|string|max:30',
            'kelas' => 'required|string|max:30',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nisn.required' => 'NISN / NIM wajib diisi.',
            'kelas.required' => 'Kelas wajib diisi.',
        ]);

        $nisn = trim($request->nisn);
        $nama = trim($request->nama_lengkap);
        $kelas = trim($request->kelas);

        // Cari siswa berdasarkan NISN
        $siswa = Siswa::where('nisn', $nisn)->first();

        if (!$siswa) {
            // Jika belum terdaftar, buat akun siswa otomatis dengan data yang dimasukkan
            $siswa = Siswa::create([
                'nisn' => $nisn,
                'nama_lengkap' => $nama,
                'kelas' => $kelas,
                'password_pin' => Hash::make('123456'),
                'no_wa' => null,
            ]);
        } else {
            // Update nama dan kelas jika ada pembaruan
            $siswa->update([
                'nama_lengkap' => $nama,
                'kelas' => $kelas,
            ]);
        }

        // Login menggunakan guard siswa
        Auth::guard('siswa')->login($siswa, true);
        $request->session()->regenerate();

        return redirect()->intended(route('siswa.beranda'))->with('success', 'Selamat datang di Sistem Bimbingan Konseling, ' . $siswa->nama_lengkap . '!');
    }

    public function showLoginGuru()
    {
        if (Auth::guard('guru_bk')->check()) {
            return redirect()->route('backend.beranda');
        }
        return view('v_auth.login_guru', [
            'judul' => 'Masuk Portal Guru BK'
        ]);
    }

    public function loginGuru(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username Guru BK wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::guard('guru_bk')->attempt(['username' => $credentials['username'], 'password' => $credentials['password']], $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('backend.beranda'))->with('success', 'Selamat datang, ' . Auth::guard('guru_bk')->user()->nama . '!');
        }

        return back()->withErrors([
            'username' => 'Username atau Password yang Anda masukkan salah.',
        ])->onlyInput('username');
    }

    public function logoutSiswa(Request $request)
    {
        Auth::guard('siswa')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('siswa.loginPage')->with('success', 'Anda telah berhasil keluar.');
    }

    public function logoutGuru(Request $request)
    {
        Auth::guard('guru_bk')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('guru.loginPage')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}
