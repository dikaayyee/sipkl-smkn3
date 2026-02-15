<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TempatPklController;
use App\Http\Controllers\PenempatanPklController;
use App\Http\Controllers\LaporanPklController;
use App\Http\Controllers\Admin\ImportController; // ✅ Tambahan Import Controller
use App\Http\Controllers\ProfileController; // ✅ Tambahan Profile Controller

// =============================
// 🔐 LOGIN & LOGOUT
// =============================
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =============================
// 👤 PROFILE (ALL AUTHENTICATED USERS)
// =============================
Route::middleware(['auth'])->group(function () {
    Route::post('/profile/update-foto', [ProfileController::class, 'updateFoto'])->name('profile.update-foto');
});


// =============================
// 👑 ADMIN AREA
// =============================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', fn() => view('dashboard.admin'))->name('admin.dashboard');

    // =============================
    // 📂 DATA MASTER
    // =============================
    Route::resource('guru', GuruController::class);
    Route::resource('siswa', SiswaController::class);
    Route::resource('tempat', TempatPklController::class);

    // =============================
    // 📍 PENEMPATAN PKL
    // =============================
    Route::get('penempatan', [PenempatanPklController::class, 'index'])->name('admin.penempatan.index');
    Route::get('penempatan/create', [PenempatanPklController::class, 'create'])->name('admin.penempatan.create');
    Route::post('penempatan', [PenempatanPklController::class, 'store'])->name('admin.penempatan.store');
    Route::get('penempatan/{penempatan}', [PenempatanPklController::class, 'show'])->name('admin.penempatan.show');
    Route::get('penempatan/{penempatan}/edit', [PenempatanPklController::class, 'edit'])->name('admin.penempatan.edit');
    Route::put('penempatan/{penempatan}', [PenempatanPklController::class, 'update'])->name('admin.penempatan.update');
    Route::delete('penempatan/{penempatan}', [PenempatanPklController::class, 'destroy'])->name('admin.penempatan.destroy');

    // =============================
    // 📄 LAPORAN PKL (ADMIN)
    // =============================
    Route::get('/laporan', [LaporanPklController::class, 'index'])->name('admin.laporan.index');
    Route::get('/laporan/{laporan}', [LaporanPklController::class, 'show'])->name('admin.laporan.show');
    Route::post('/laporan/{laporan}/validasi', [LaporanPklController::class, 'validasi'])->name('admin.laporan.validasi');
    Route::delete('/laporan/{laporan}', [LaporanPklController::class, 'destroy'])->name('admin.laporan.destroy');

    // =============================
    // 📥 IMPORT DATA EXCEL
    // =============================
    Route::get('/import', [ImportController::class, 'index'])->name('admin.import.index');

    Route::post('/import/guru', [ImportController::class, 'importGuru'])
        ->name('admin.import.guru');

    Route::post('/import/siswa', [ImportController::class, 'importSiswa'])
        ->name('admin.import.siswa');

    Route::post('/import/tempat', [ImportController::class, 'importTempat'])
        ->name('admin.import.tempat');

    Route::post('/import/penempatan', [ImportController::class, 'importPenempatan'])
        ->name('admin.import.penempatan');
    
    // =============================
    // 📥 DOWNLOAD TEMPLATE EXCEL
    // =============================
    Route::get('/template/guru', [ImportController::class, 'templateGuru'])
        ->name('admin.template.guru');

    Route::get('/template/siswa', [ImportController::class, 'templateSiswa'])
        ->name('admin.template.siswa');

    Route::get('/template/tempat', [ImportController::class, 'templateTempat'])
        ->name('admin.template.tempat');

    Route::get('/template/penempatan', [ImportController::class, 'templatePenempatan'])
        ->name('admin.template.penempatan');

});


// =============================
// 🧑‍🏫 GURU AREA
// =============================
Route::middleware(['auth', 'role:guru'])->prefix('guru')->group(function () {

    Route::get('/dashboard', fn() => view('dashboard.guru'))->name('guru.dashboard');

    Route::get('/bimbingan', 
        [App\Http\Controllers\SiswaBimbinganController::class, 'index']
    )->name('guru.bimbingan.index');

    // 📄 GURU LAPORAN
    Route::get('/laporan', [LaporanPklController::class, 'index'])->name('guru.laporan.index');
    Route::get('/laporan/{laporan}', [LaporanPklController::class, 'show'])->name('guru.laporan.show');
    Route::post('/laporan/{laporan}/validasi', [LaporanPklController::class, 'validasi'])->name('guru.laporan.validasi');
});


// =============================
// 🎓 SISWA AREA
// =============================
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->group(function () {

    Route::get('/dashboard', fn() => view('dashboard.siswa'))->name('siswa.dashboard');

    Route::get('/tempat-pkl', 
        [App\Http\Controllers\SiswaTempatPklController::class, 'index']
    )->name('siswa.tempatpkl');

    Route::get('/pembimbing', 
        [App\Http\Controllers\SiswaPembimbingController::class, 'index']
    )->name('siswa.pembimbing.index');

    // 📄 SISWA LAPORAN
    Route::get('/laporan', [LaporanPklController::class, 'index'])->name('siswa.laporan.index');
    Route::get('/laporan/create', [LaporanPklController::class, 'create'])->name('siswa.laporan.create');
    Route::post('/laporan', [LaporanPklController::class, 'store'])->name('siswa.laporan.store');
    Route::get('/laporan/{laporan}', [LaporanPklController::class, 'show'])->name('siswa.laporan.show');
    Route::get('/laporan/{laporan}/edit', [LaporanPklController::class, 'edit'])->name('siswa.laporan.edit');
    Route::put('/laporan/{laporan}', [LaporanPklController::class, 'update'])->name('siswa.laporan.update');
    Route::delete('/laporan/{laporan}', [LaporanPklController::class, 'destroy'])->name('siswa.laporan.destroy');
});