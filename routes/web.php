<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PembelajaranController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\LaporanSemesterController;

use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Pembelajaran;

// =====================================
// HALAMAN UTAMA
// =====================================

Route::get('/', function () {
    return redirect('/login');
});

// =====================================
// LOGIN
// =====================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

});

// =====================================
// DASHBOARD ADMIN
// =====================================

Route::get('/dashboard', function () {

    $jumlahSiswa = Siswa::count();
    $jumlahGuru = Guru::count();
    $jumlahPembelajaran = Pembelajaran::count();

    return view('dashboard', compact(
        'jumlahSiswa',
        'jumlahGuru',
        'jumlahPembelajaran'
    ));

})->middleware(['auth', 'role:admin'])
  ->name('dashboard');

// =====================================
// DASHBOARD GURU
// =====================================

Route::get('/guru/dashboard', function () {
    return redirect()->route('materi.index');
})->middleware(['auth', 'role:guru'])
  ->name('guru.dashboard');

// =====================================
// DASHBOARD KURIKULUM
// =====================================

Route::get('/kurikulum/dashboard', function () {
    return redirect()->route('mata-pelajaran.index');
})->middleware(['auth', 'role:kurikulum'])
  ->name('kurikulum.dashboard');

// =====================================
// DASHBOARD SISWA
// =====================================

Route::get('/siswa/dashboard', function () {
    return redirect()->route('materi.index');
})->middleware(['auth', 'role:siswa'])
  ->name('siswa.dashboard');

// =====================================
// ROUTE YANG MEMBUTUHKAN LOGIN
// =====================================

Route::middleware('auth')->group(function () {

    // =================================
    // PENGUMUMAN
    // =================================

    Route::get('/pengumuman', [PengumumanController::class, 'index'])
        ->middleware('role:admin,guru,kurikulum,siswa')
        ->name('pengumuman.index');

    Route::middleware('role:admin,guru')->group(function () {

        Route::get('/pengumuman/create', [PengumumanController::class, 'create'])
            ->name('pengumuman.create');

        Route::post('/pengumuman', [PengumumanController::class, 'store'])
            ->name('pengumuman.store');

        Route::delete('/pengumuman/{pengumuman}', [PengumumanController::class, 'destroy'])
            ->name('pengumuman.destroy');

    });

    // =================================
    // LOGOUT
    // =================================

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // =================================
    // ADMIN
    // =================================

    Route::middleware('role:admin')->group(function () {

        Route::resource('siswa', SiswaController::class);

        Route::resource('guru', GuruController::class);

        Route::resource('pembelajaran', PembelajaranController::class);

        Route::resource('users', UserController::class)
            ->except(['show']);

    });

    // =================================
    // ADMIN DAN KURIKULUM
    // =================================

    Route::middleware('role:admin,kurikulum')->group(function () {

        Route::resource(
            'mata-pelajaran',
            MataPelajaranController::class
        );

        Route::resource(
            'kategori',
            KategoriController::class
        );

        // Laporan PDF Materi
        Route::get('/laporan-materi-pdf',
            [MateriController::class, 'laporanPDF']
        )->name('materi.laporanPDF');

        // Laporan Per Semester
        Route::get('/laporan-semester',
            [LaporanSemesterController::class, 'index']
        )->name('laporan-semester.index');

    });

    // =================================
    // ADMIN DAN GURU: KELOLA MATERI
    // =================================

    Route::middleware('role:admin,guru')->group(function () {

        Route::get('/materi/create',
            [MateriController::class, 'create']
        )->name('materi.create');

        Route::post('/materi',
            [MateriController::class, 'store']
        )->name('materi.store');

        Route::get('/materi/{materi}/edit',
            [MateriController::class, 'edit']
        )->name('materi.edit');

        Route::put('/materi/{materi}',
            [MateriController::class, 'update']
        )->name('materi.update');

        Route::delete('/materi/{materi}',
            [MateriController::class, 'destroy']
        )->name('materi.destroy');

    });

    // =================================
    // SEMUA ROLE: LIHAT MATERI
    // =================================

    Route::middleware('role:admin,guru,kurikulum,siswa')->group(function () {

        Route::get('/materi',
            [MateriController::class, 'index']
        )->name('materi.index');

        Route::get('/materi/{materi}',
            [MateriController::class, 'show']
        )->name('materi.show');

    });

});