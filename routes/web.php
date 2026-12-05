<?php

use App\Http\Controllers\Admin\AkunGuruController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\PenugasanGuruController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Guru\KelasSiswaController;
use App\Http\Controllers\Guru\NilaiController;
use App\Http\Controllers\Guru\RekapNilaiController as GuruRekapNilaiController;
use App\Http\Controllers\Kepsek\LaporanController as KepsekLaporanController;
use App\Http\Controllers\Kepsek\RekapNilaiController as KepsekRekapNilaiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(AuthController::homeRouteForRole(Auth::user()));
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::put('/guru/ganti-password', [AuthController::class, 'updatePassword'])
        ->middleware('role:guru')
        ->name('guru.password.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data Guru
    Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');
    Route::post('/guru', [GuruController::class, 'store'])->name('guru.store');
    Route::put('/guru/{guru}', [GuruController::class, 'update'])->name('guru.update');
    Route::patch('/guru/{guru}/status', [GuruController::class, 'toggleStatus'])->name('guru.toggle-status');

    // Data Siswa
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
    Route::put('/siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::patch('/siswa/{siswa}/status', [SiswaController::class, 'toggleStatus'])->name('siswa.toggle-status');

    // Data Kelas
    Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
    Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
    Route::put('/kelas/{kela}', [KelasController::class, 'update'])->name('kelas.update');
    Route::delete('/kelas/{kela}', [KelasController::class, 'destroy'])->name('kelas.destroy');

    // Data Mata Pelajaran
    Route::get('/mapel', [MapelController::class, 'index'])->name('mapel.index');
    Route::post('/mapel', [MapelController::class, 'store'])->name('mapel.store');
    Route::put('/mapel/{mapel}', [MapelController::class, 'update'])->name('mapel.update');
    Route::patch('/mapel/{mapel}/status', [MapelController::class, 'toggleStatus'])->name('mapel.toggle-status');

    // Tahun Ajaran & Semester
    Route::get('/tahun-ajaran', [TahunAjaranController::class, 'index'])->name('tahun-ajaran.index');
    Route::post('/tahun-ajaran', [TahunAjaranController::class, 'store'])->name('tahun-ajaran.store');
    Route::patch('/tahun-ajaran/{tahunAjaran}/activate', [TahunAjaranController::class, 'activateTahunAjaran'])->name('tahun-ajaran.activate');
    Route::patch('/semester/{semester}/activate', [TahunAjaranController::class, 'activateSemester'])->name('semester.activate');

    // Laporan & Cetak Rapor
    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export-pdf', [AdminLaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
    Route::get('/laporan/cetak-rapor/{siswa}', [AdminLaporanController::class, 'cetakRapor'])->name('laporan.cetak-rapor');

    // Akun Guru
    Route::get('/akun-guru', [AkunGuruController::class, 'index'])->name('akun-guru.index');
    Route::post('/akun-guru', [AkunGuruController::class, 'store'])->name('akun-guru.store');
    Route::patch('/akun-guru/{user}/status', [AkunGuruController::class, 'toggleStatus'])->name('akun-guru.toggle-status');
    Route::patch('/akun-guru/{user}/reset-password', [AkunGuruController::class, 'resetPassword'])->name('akun-guru.reset-password');

    // Penugasan Guru
    Route::get('/penugasan-guru', [PenugasanGuruController::class, 'index'])->name('penugasan-guru.index');
    Route::post('/penugasan-guru', [PenugasanGuruController::class, 'store'])->name('penugasan-guru.store');
    Route::delete('/penugasan-guru/{penugasanGuru}', [PenugasanGuruController::class, 'destroy'])->name('penugasan-guru.destroy');
});

Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/kelas-siswa', [KelasSiswaController::class, 'index'])->name('kelas.index');
    Route::get('/input-nilai', [NilaiController::class, 'index'])->name('nilai.index');
    Route::post('/input-nilai', [NilaiController::class, 'store'])->name('nilai.store');
    Route::get('/rekap-nilai', [GuruRekapNilaiController::class, 'index'])->name('rekap.index');
});

Route::middleware(['auth', 'role:kepsek'])->prefix('kepsek')->name('kepsek.')->group(function () {
    Route::get('/rekap-nilai', [KepsekRekapNilaiController::class, 'index'])->name('rekap.index');
    Route::get('/laporan', [KepsekLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export-pdf', [KepsekLaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
});
