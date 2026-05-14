<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\CutiController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


// =====================================================
// DASHBOARD REDIRECT BERDASARKAN ROLE
// =====================================================
Route::get('/dashboard', function () {

    if (auth()->user()->hasRole('admin')) {
        return redirect('/admin/dashboard');
    }

    if (auth()->user()->hasRole('hrd')) {
        return redirect('/hrd/dashboard');
    }

    if (auth()->user()->hasRole('manager')) {
        return redirect('/manager/dashboard');
    }

    if (auth()->user()->hasRole('pegawai')) {
        return redirect('/pegawai/dashboard');
    }

    abort(403);
})->middleware(['auth'])->name('dashboard');



// =====================================================
// AUTH
// =====================================================
Route::middleware(['auth'])->group(function () {

    // ==========================================
    // PROFILE
    // ==========================================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');



    // =====================================================
    // ADMIN
    // =====================================================
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {

        // dashboard
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // user management
        Route::get('/user', [UserController::class, 'index'])->name('admin.user.index');

        Route::get('/user/create', [UserController::class, 'create'])->name('admin.user.create');

        Route::post('/user/store', [UserController::class, 'store'])->name('admin.user.store');

        // karyawan
        Route::resource('karyawan', KaryawanController::class);

        // semua data cuti
        Route::get('/cuti', [CutiController::class, 'index'])->name('admin.cuti.index');
    });



    // =====================================================
    // HRD
    // =====================================================
    Route::middleware(['role:hrd|admin'])->prefix('hrd')->group(function () {

        // dashboard
        Route::get('/dashboard', function () {
            return view('hrd.dashboard');
        })->name('hrd.dashboard');

        // data karyawan
        Route::resource('karyawan', KaryawanController::class);

        // lihat data cuti
        Route::get('/cuti', [CutiController::class, 'index'])->name('hrd.cuti.index');
    });



    // =====================================================
    // MANAGER
    // =====================================================
    Route::middleware(['role:manager|admin'])->prefix('manager')->group(function () {
        // dashboard
        Route::get('/dashboard', function () {
            return view('manager.dashboard');
        })->name('manager.dashboard');

        // approval cuti
        Route::get('/cuti', [CutiController::class, 'index'])->name('manager.cuti.index');

        Route::get('/cuti/{id}/approve', [CutiController::class, 'approve'])
            ->name('cuti.approve');

        Route::get('/cuti/{id}/reject', [CutiController::class, 'reject'])
            ->name('cuti.reject');
    });



    // =====================================================
    // PEGAWAI
    // =====================================================
    Route::middleware(['role:pegawai|admin'])->prefix('pegawai')->group(function () {
        // dashboard
        Route::get('/dashboard', function () {
            return view('pegawai.dashboard');
        })->name('pegawai.dashboard');

        // lihat cuti sendiri
        Route::get('/cuti', [CutiController::class, 'index'])
            ->name('pegawai.cuti.index');

        // form pengajuan
        Route::get('/cuti/create', [CutiController::class, 'create'])
            ->name('pegawai.cuti.create');

        // simpan pengajuan
        Route::post('/cuti/store', [CutiController::class, 'store'])
            ->name('pegawai.cuti.store');

        // absensi
        Route::get('/absensi', [AbsensiController::class, 'index'])
            ->name('pegawai.absensi.index');

        Route::get('/absensi/create', [AbsensiController::class, 'create'])
            ->name('pegawai.absensi.create');

        Route::post('/absensi/store', [AbsensiController::class, 'store'])
            ->name('pegawai.absensi.store');
    });
});



require __DIR__ . '/auth.php';
