<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KuisController;
use App\Http\Controllers\MateriController as PublicMateriController;
use App\Http\Controllers\Pengajar\DashboardController as PengajarDashboardController;
use App\Http\Controllers\Pengajar\KoreksiController as PengajarKoreksiController;
use App\Http\Controllers\Pengajar\KuisController as PengajarKuisController;
use App\Http\Controllers\Pengajar\MateriController as PengajarMateriController;
use App\Http\Controllers\Pengajar\SoalController as PengajarSoalController;
use App\Http\Controllers\PeringkatController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik
|--------------------------------------------------------------------------
| Daftar dan detail kuis dapat dilihat siapa saja, tetapi pengerjaan kuis
| hanya untuk siswa yang sudah login (nama peserta diambil dari akunnya).
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/materi', [PublicMateriController::class, 'index'])->name('materi.index');
Route::get('/materi/{materi}', [PublicMateriController::class, 'show'])->name('materi.show');

Route::get('/kuis', [KuisController::class, 'index'])->name('kuis.index');
Route::get('/kuis/{kuis}', [KuisController::class, 'show'])->name('kuis.show');

Route::middleware('role:siswa')->group(function () {
    Route::get('/kuis/{kuis}/mainkan', [KuisController::class, 'play'])->name('kuis.play');
    Route::post('/kuis/{kuis}/selesai', [KuisController::class, 'submit'])->name('kuis.submit');
    Route::get('/kuis/{kuis}/hasil/{hasil}', [KuisController::class, 'hasil'])->name('kuis.hasil');
});

Route::get('/peringkat', [PeringkatController::class, 'index'])->name('peringkat.index');

/*
|--------------------------------------------------------------------------
| Autentikasi per Peran
|--------------------------------------------------------------------------
*/
Route::get('/login/{role}', [LoginController::class, 'showForm'])
    ->whereIn('role', ['admin', 'pengajar', 'siswa'])
    ->name('login.form');
Route::post('/login/{role}', [LoginController::class, 'login'])
    ->whereIn('role', ['admin', 'pengajar', 'siswa'])
    ->name('login.attempt');
Route::post('/logout/{role}', [LoginController::class, 'logout'])
    ->whereIn('role', ['admin', 'pengajar', 'siswa'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Registrasi per Peran
|--------------------------------------------------------------------------
| Siswa dan pengajar dapat mendaftar sendiri. Admin hanya dapat dibuat
| oleh admin yang sudah login melalui rute dengan middleware role:admin.
*/
Route::get('/register/{role}', [RegisterController::class, 'showForm'])
    ->whereIn('role', ['siswa', 'pengajar'])
    ->name('register.form');
Route::post('/register/{role}', [RegisterController::class, 'register'])
    ->whereIn('role', ['siswa', 'pengajar'])
    ->name('register.attempt');

Route::middleware('role:admin')->group(function () {
    Route::get('/register/admin', [RegisterController::class, 'showForm'])
        ->defaults('role', 'admin')
        ->name('register.admin.form');
    Route::post('/register/admin', [RegisterController::class, 'register'])
        ->defaults('role', 'admin')
        ->name('register.admin.attempt');
});

/*
|--------------------------------------------------------------------------
| Area Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::get('kuis', [AdminDashboardController::class, 'semuaKuis'])->name('kuis.index');
    Route::get('hasil', [AdminDashboardController::class, 'semuaHasil'])->name('hasil.index');
});

/*
|--------------------------------------------------------------------------
| Area Pengajar
|--------------------------------------------------------------------------
*/
Route::prefix('pengajar')->name('pengajar.')->middleware('role:pengajar')->group(function () {
    Route::get('/', PengajarDashboardController::class)->name('dashboard');

    Route::get('koreksi', [PengajarKoreksiController::class, 'index'])->name('koreksi.index');
    Route::put('koreksi/{jawaban}', [PengajarKoreksiController::class, 'update'])->name('koreksi.update');

    Route::get('kuis/{kuis}/soal/tambah', [PengajarSoalController::class, 'create'])->name('kuis.soal.create');
    Route::post('kuis/{kuis}/soal', [PengajarSoalController::class, 'store'])->name('kuis.soal.store');
    Route::post('soal/{soal}/opsi', [PengajarSoalController::class, 'storeOpsi'])->name('soal.opsi.store');
    Route::delete('opsi/{opsi}', [PengajarSoalController::class, 'destroyOpsi'])->name('soal.opsi.destroy');

    Route::resource('kuis', PengajarKuisController::class);
    Route::resource('materi', PengajarMateriController::class)->except('show');
    Route::resource('soal', PengajarSoalController::class)->only(['edit', 'update', 'destroy']);
});

/*
|--------------------------------------------------------------------------
| Area Siswa
|--------------------------------------------------------------------------
*/
Route::prefix('siswa')->name('siswa.')->middleware('role:siswa')->group(function () {
    Route::get('/', SiswaDashboardController::class)->name('dashboard');
    Route::get('materi', [SiswaDashboardController::class, 'materi'])->name('materi.index');
    Route::get('materi/{materi}', [SiswaDashboardController::class, 'showMateri'])->name('materi.show');
    Route::get('kuis', [SiswaDashboardController::class, 'kuis'])->name('kuis.index');
    Route::get('kuis/{kuis}/mulai', [SiswaDashboardController::class, 'mulaiKuis'])->name('kuis.mulai');
    Route::get('kuis/{kuis}/hasil', [SiswaDashboardController::class, 'hasilKuis'])->name('kuis.hasil');
    Route::get('riwayat', [SiswaDashboardController::class, 'riwayat'])->name('riwayat.index');
});
