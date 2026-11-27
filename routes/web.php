<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

// Siswa Controllers
use App\Http\Controllers\Siswa\BerandaSiswaController;
use App\Http\Controllers\Siswa\TesMinatSiswaController;
use App\Http\Controllers\Siswa\LaporanSiswaController;
use App\Http\Controllers\Siswa\JadwalKonselingSiswaController;
use App\Http\Controllers\Siswa\EdukasiSiswaController;

// Backend Controllers
use App\Http\Controllers\Backend\BerandaBackendController;
use App\Http\Controllers\Backend\LaporanKasusBackendController;
use App\Http\Controllers\Backend\JadwalKonselingBackendController;
use App\Http\Controllers\Backend\LogbookBackendController;
use App\Http\Controllers\Backend\SiswaBackendController;
use App\Http\Controllers\Backend\SoalBakatMinatBackendController;
use App\Http\Controllers\Backend\ArtikelBackendController;
use App\Http\Controllers\Backend\LaporanRekapBackendController;
use App\Http\Controllers\Backend\HasilTesBackendController;

// ─── Halaman Awal ──────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('siswa.loginPage');
});

// ─── Autentikasi Siswa & Guru BK ───────────────────────────────
Route::get('/siswa/login', [LoginController::class, 'showLoginSiswa'])->name('siswa.loginPage');
Route::post('/siswa/login', [LoginController::class, 'loginSiswa'])->name('siswa.login');
Route::post('/siswa/logout', [LoginController::class, 'logoutSiswa'])->name('siswa.logout');

Route::get('/guru/login', [LoginController::class, 'showLoginGuru'])->name('guru.loginPage');
Route::post('/guru/login', [LoginController::class, 'loginGuru'])->name('guru.login');
Route::post('/guru/logout', [LoginController::class, 'logoutGuru'])->name('guru.logout');

// ─── AREA SISWA (auth:siswa) ───────────────────────────────────
Route::middleware('auth:siswa')->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/beranda', [BerandaSiswaController::class, 'index'])->name('beranda');

    // Tes Minat & Bakat
    Route::get('/tes-minat', [TesMinatSiswaController::class, 'index'])->name('tes-minat.index');
    Route::get('/tes-minat/mulai', [TesMinatSiswaController::class, 'create'])->name('tes-minat.create');
    Route::post('/tes-minat/simpan', [TesMinatSiswaController::class, 'store'])->name('tes-minat.store');
    Route::get('/tes-minat/{id}', [TesMinatSiswaController::class, 'show'])->name('tes-minat.show');

    // Laporan Kasus
    Route::get('/laporan', [LaporanSiswaController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/buat', [LaporanSiswaController::class, 'create'])->name('laporan.create');
    Route::post('/laporan/simpan', [LaporanSiswaController::class, 'store'])->name('laporan.store');

    // Jadwal Konseling
    Route::get('/jadwal', [JadwalKonselingSiswaController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/booking', [JadwalKonselingSiswaController::class, 'create'])->name('jadwal.create');
    Route::post('/jadwal/simpan', [JadwalKonselingSiswaController::class, 'store'])->name('jadwal.store');

    // Pusat Edukasi
    Route::get('/edukasi', [EdukasiSiswaController::class, 'index'])->name('edukasi.index');
    Route::get('/edukasi/{id}', [EdukasiSiswaController::class, 'show'])->name('edukasi.show');
});

// ─── AREA GURU BK (auth:guru_bk) ───────────────────────────────
Route::middleware('auth:guru_bk')->prefix('backend')->name('backend.')->group(function () {
    Route::get('/beranda', [BerandaBackendController::class, 'index'])->name('beranda');

    // Laporan Kasus
    Route::resource('laporan-kasus', LaporanKasusBackendController::class)->only(['index', 'show', 'destroy']);
    Route::put('/laporan-kasus/{id}/status', [LaporanKasusBackendController::class, 'updateStatus'])->name('laporan-kasus.status');

    // Jadwal Konseling
    Route::resource('jadwal', JadwalKonselingBackendController::class)->except(['edit', 'update', 'show']);
    Route::put('/jadwal/{id}/status', [JadwalKonselingBackendController::class, 'updateStatus'])->name('jadwal.status');

    // Logbook Konseling Rahasia
    Route::get('/logbook/catat/{jadwal_id}', [LogbookBackendController::class, 'create'])->name('logbook.create');
    Route::post('/logbook/simpan', [LogbookBackendController::class, 'store'])->name('logbook.store');
    Route::get('/logbook/{id}', [LogbookBackendController::class, 'show'])->name('logbook.show');

    // Hasil Evaluasi Tes Bakat & Minat Siswa
    Route::get('/hasil-tes', [HasilTesBackendController::class, 'index'])->name('hasil-tes.index');
    Route::get('/hasil-tes/{id}', [HasilTesBackendController::class, 'show'])->name('hasil-tes.show');
    Route::get('/hasil-tes/{id}/cetak', [HasilTesBackendController::class, 'cetakSiswa'])->name('hasil-tes.cetak');
    Route::delete('/hasil-tes/{id}', [HasilTesBackendController::class, 'destroy'])->name('hasil-tes.destroy');

    // Master Siswa & Bank Soal & Artikel
    Route::resource('siswa', SiswaBackendController::class);
    Route::resource('soal', SoalBakatMinatBackendController::class)->except(['show']);
    Route::resource('artikel', ArtikelBackendController::class)->except(['show']);

    // Rekap & Cetak Laporan
    Route::get('/laporan', [LaporanRekapBackendController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak-kasus', [LaporanRekapBackendController::class, 'cetakKasus'])->name('laporan.cetak-kasus');
    Route::get('/laporan/cetak-tes', [LaporanRekapBackendController::class, 'cetakTes'])->name('laporan.cetak-tes');
});
