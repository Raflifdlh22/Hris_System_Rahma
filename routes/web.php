<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\CutiController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    // --- PROFILE ROUTES ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // --- CUTI ROUTES ---
    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/cuti', [CutiController::class, 'index'])->name('cuti.index');
        Route::get('/cuti/{id}/approve', [CutiController::class, 'approve'])->name('cuti.approve');
        Route::get('/cuti/{id}/reject', [CutiController::class, 'reject'])->name('cuti.reject');
    });

    Route::middleware(['auth', 'role:pegawai'])->group(function () {
        Route::get('/cuti/create', [CutiController::class, 'create'])->name('cuti.create');
        Route::post('/cuti/store', [CutiController::class, 'store'])->name('cuti.store');
    });

    Route::resource('karyawan', KaryawanController::class);
});

require __DIR__ . '/auth.php';
