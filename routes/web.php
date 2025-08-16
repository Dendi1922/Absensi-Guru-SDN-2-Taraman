<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\KepsekController;
use App\Http\Controllers\AdminController;
Route::get('/', function () {
    return redirect('/login');
});

// Redirect berdasarkan role setelah login
Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'guru') {
        return redirect()->route('guru.dashboard');
    } elseif ($user->role === 'admin') {
        return redirect()->route('admin.kelola.guru');
    } elseif ($user->role === 'kepsek' || $user->role === 'kepala_sekolah') {
        return redirect()->route('kepsek.dashboard');
    }

    return abort(403, 'Unauthorized');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Dashboard Guru + Absensi
Route::middleware(['auth', 'verified'])->prefix('guru')->group(function () {
    Route::get('/dashboard', [AbsensiController::class, 'index'])->name('guru.dashboard');
    Route::get('/data', [AbsensiController::class, 'dataGuru'])->name('guru.data');
    Route::get('/guru/edit', [AbsensiController::class, 'edit'])->name('guru.edit.profil');
    Route::put('/guru/update/{id}', [AbsensiController::class, 'update'])->name('guru.update.profil');

    Route::resource('/absensi', AbsensiController::class)->names([
        'index' => 'guru.absensi.index',
        'create' => 'guru.absensi.create',
        'store' => 'guru.absensi.store',
        'show' => 'guru.absensi.show',
        'edit' => 'guru.absensi.edit',
        'update' => 'guru.absensi.update',
        'destroy' => 'guru.absensi.destroy',
    ]);
});

// Dashboard Admin
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/kelola-guru', [AdminController::class, 'kelolaGuru'])->name('kelola.guru');
});


// Kelola Data Guru (Admin) – CRUD

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/kelola-guru', [AdminController::class, 'kelolaGuru'])->name('kelola.guru');
    Route::get('/kelola-guru/create', [AdminController::class, 'createGuru'])->name('kelola.guru.create');
    Route::post('/kelola-guru', [AdminController::class, 'storeGuru'])->name('kelola.guru.store');
    Route::get('/kelola-guru/{id}/edit', [AdminController::class, 'editGuru'])->name('kelola.guru.edit');
    Route::put('/kelola-guru/{id}', [AdminController::class, 'updateGuru'])->name('kelola.guru.update');
    Route::delete('/kelola-guru/{id}', [AdminController::class, 'deleteGuru'])->name('kelola.guru.delete');
    Route::get('/kelola-absensi', [AdminController::class, 'kelolaAbsensi'])->name('kelola.absensi');

    // CRUD untuk Kelola Absensi
    
    Route::get('/kelola-absensi', [AdminController::class, 'kelolaAbsensi'])->name('kelola.absensi');
    Route::get('/kelola-absensi/create', [AdminController::class, 'createAbsensi'])->name('kelola.absensi.create');
    Route::post('/kelola-absensi', [AdminController::class, 'storeAbsensi'])->name('kelola.absensi.store');
    Route::get('/kelola-absensi/{id}/edit', [AdminController::class, 'editAbsensi'])->name('kelola.absensi.edit');
    Route::put('/kelola-absensi/{id}', [AdminController::class, 'updateAbsensi'])->name('kelola.absensi.update');
    Route::delete('/kelola-absensi/{id}', [AdminController::class, 'deleteAbsensi'])->name('kelola.absensi.delete');


});


// Dashboard Kepala Sekolah – Mendukung filter tanggal + export PDF
Route::middleware(['auth', 'verified'])->prefix('kepsek')->group(function () {
    Route::get('/dashboard', [KepsekController::class, 'index'])->name('kepsek.dashboard');
    Route::get('/data-guru', [KepsekController::class, 'dataGuru'])->name('kepsek.data.guru');

    // untuk export PDF
    Route::get('/kepsek/export/pdf', [KepsekController::class, 'exportPDF'])->name('kepala.export.pdf');
});

require __DIR__.'/auth.php';