<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PembelajaranController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\KategoriController;

use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Pembelajaran;

// Halaman utama
Route::get('/', function () {
    return redirect('/login');
});

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

// Dashboard
Route::get('/dashboard', function () {
    $jumlahSiswa = Siswa::count();
    $jumlahGuru = Guru::count();
    $jumlahPembelajaran = Pembelajaran::count();

    return view('dashboard', compact(
        'jumlahSiswa',
        'jumlahGuru',
        'jumlahPembelajaran'
    ));
})->middleware('auth')->name('dashboard');

// Halaman yang membutuhkan login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Data Siswa
    Route::resource('siswa', SiswaController::class);

    // Data Guru
    Route::resource('guru', GuruController::class);

    // Data Pembelajaran
    Route::resource('pembelajaran', PembelajaranController::class);

    // Laporan PDF Materi
    Route::get('/laporan-materi-pdf',
        [MateriController::class, 'laporanPDF']
    )->name('materi.laporanPDF');

    // Data Materi
    Route::resource('materi', MateriController::class);

    // Data Mata Pelajaran
    Route::resource('mata-pelajaran', MataPelajaranController::class);

    // Data Kategori
    Route::resource('kategori', KategoriController::class);

});