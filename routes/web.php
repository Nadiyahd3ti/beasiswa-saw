<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// PUBLIC
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\InformasiController;

// PENDAFTAR
use App\Http\Controllers\PendaftarController;
use App\Http\Controllers\BiodataController;
use App\Http\Controllers\UploadDokumenController;
use App\Http\Controllers\StatusPendaftaranController;
use App\Http\Controllers\ProfileController;

// ADMIN
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AdminPendaftarController;
use App\Http\Controllers\KelolaPendaftarController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\KuotaJalurController;
use App\Http\Controllers\SAWController;
use App\Http\Controllers\SAWExportController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// ============================
// ROUTE UMUM (TANPA LOGIN)
// ============================

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/syarat', [InformasiController::class, 'syarat'])->name('syarat');
Route::get('/beasiswa', [InformasiController::class, 'beasiswa'])->name('beasiswa');
Route::get('/seleksi', [InformasiController::class, 'seleksi'])->name('seleksi');
Route::get('/persyaratan', [InformasiController::class, 'persyaratan'])->name('persyaratan');

// ============================
// AUTH: LOGIN & REGISTER
// ============================

// Tampilkan form pilih jalur
Route::get('/pilih-jalur', [RegisterController::class, 'formPilihJalur'])->name('register.jalur.form');

// Proses klik tombol jalur pendaftaran (dengan parameter)
Route::get('/register/jalur/{jalur}', [RegisterController::class, 'pilihJalur'])->name('register.jalur');

// Formulir register (setelah pilih jalur)
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);


Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::post('/register', [RegisterController::class, 'register']);

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout')->middleware('auth');

// ============================
// ROUTE PENDAFTAR
// ============================

Route::middleware('auth')->prefix('dashboard')->name('pendaftar.')->group(function () {
    Route::get('/', [PendaftarController::class, 'index'])->name('dashboard');

    Route::get('/biodata', [BiodataController::class, 'index'])->name('biodata.index');
    Route::post('/biodata', [BiodataController::class, 'store'])->name('biodata.store');

    Route::get('/dokumen', [UploadDokumenController::class, 'index'])->name('dokumen');
    Route::get('/dokumen/upload', [UploadDokumenController::class, 'create'])->name('dokumen.create');
    Route::post('/dokumen', [UploadDokumenController::class, 'store'])->name('dokumen.store');
    Route::get('/dokumen/edit', [UploadDokumenController::class, 'edit'])->name('dokumen.edit');
    Route::post('/dokumen/update', [UploadDokumenController::class, 'update'])->name('dokumen.update');

    Route::get('/status', [StatusPendaftaranController::class, 'index'])->name('status');
});

// ============================
// PROFILE UMUM (SETELAH LOGIN)
// ============================

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
});

// ============================
// ADMIN LOGIN SAJA
// ============================

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login.submit');
});

// ============================
// ADMIN (SETELAH LOGIN)
// ============================

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/pendaftar', [KelolaPendaftarController::class, 'index'])->name('pendaftar');
    Route::get('/pendaftar/{id}/detail', [AdminController::class, 'showDetail'])->name('pendaftar.detail');
    Route::put('/pendaftar/verifikasi/{id}', [AdminPendaftarController::class, 'verifikasi'])->name('pendaftar.verifikasi');
    Route::delete('/pendaftar/{id}', [AdminPendaftarController::class, 'destroy'])->name('pendaftar.destroy');
    Route::put('/pendaftar/{id}/status', [StatusPendaftaranController::class, 'updateStatus'])->name('pendaftar.updateStatus');

    Route::get('/kriteria', [KriteriaController::class, 'index'])->name('kriteria.index');
    Route::get('/kriteria/create', [KriteriaController::class, 'create'])->name('kriteria.create');
    Route::post('/kriteria', [KriteriaController::class, 'store'])->name('kriteria.store');
    Route::get('/kriteria/{id}/edit', [KriteriaController::class, 'edit'])->name('kriteria.edit');
    Route::put('/kriteria/{id}', [KriteriaController::class, 'update'])->name('kriteria.update');
    Route::delete('/kriteria/{id}', [KriteriaController::class, 'destroy'])->name('kriteria.destroy');

    Route::get('/kuota-jalur', [KuotaJalurController::class, 'index'])->name('kuota.index');
    Route::get('/kuota-jalur/create', [KuotaJalurController::class, 'create'])->name('kuota.create');
    Route::post('/kuota-jalur', [KuotaJalurController::class, 'store'])->name('kuota.store');
    Route::get('/kuota-jalur/{id}/edit', [KuotaJalurController::class, 'edit'])->name('kuota.edit');
    Route::put('/kuota-jalur/{id}', [KuotaJalurController::class, 'update'])->name('kuota.update');
    Route::delete('/kuota-jalur/{id}', [KuotaJalurController::class, 'destroy'])->name('kuota.destroy');

    Route::get('/pendaftar/hitung-saw', [SAWController::class, 'hitung'])->name('hitungSAW');
    Route::get('/hasil-saw/export/{format}', [SAWExportController::class, 'export'])->name('saw.export');

    Route::get('/profil', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profil', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
});
