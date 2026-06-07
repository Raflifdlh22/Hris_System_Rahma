<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\CutiController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\Admin\UserController;
use App\Models\User;
use App\Models\Absensi;
use App\Models\Cuti;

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
        return redirect()->route('admin.dashboard');
    }

    if (auth()->user()->hasRole('hrd')) {
        return redirect()->route('hrd.dashboard');
    }

    if (auth()->user()->hasRole('manager')) {
        return redirect()->route('manager.dashboard');
    }

    if (auth()->user()->hasRole('pegawai')) {
        return redirect()->route('pegawai.dashboard');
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

            $totalPegawai = User::role('pegawai')->count();

            $hadirHariIni = Absensi::whereDate('created_at', now())->count();

            $pendingCuti = Cuti::where('status', 'pending')->count();

            $totalManager = User::role('manager')->count();

            return view('admin.dashboard', compact(
                'totalPegawai',
                'hadirHariIni',
                'pendingCuti',
                'totalManager'
            ));
        })->name('admin.dashboard');

        // user management
        Route::get('/user', [UserController::class, 'index'])
            ->name('admin.user.index');
        Route::get('/user/create', [UserController::class, 'create'])
            ->name('admin.user.create');
        Route::post('/user/store', [UserController::class, 'store'])
            ->name('admin.user.store');
        Route::get('/user/{id}/edit', [UserController::class, 'edit'])
            ->name('admin.user.edit');
        Route::put('/user/{id}/update', [UserController::class, 'update'])
            ->name('admin.user.update');
        Route::delete('/user/{id}/delete', [UserController::class, 'destroy'])
            ->name('admin.user.delete');

        // karyawan
        Route::resource('karyawan', KaryawanController::class);

        // semua data cuti
        Route::get('/cuti', [CutiController::class, 'index'])->name('admin.cuti.index');

        // =====================================================
        // MONITORING ABSENSI
        // =====================================================
        Route::get('/absensi', [AbsensiController::class, 'harian'])
            ->name('admin.absensi.harian');

        Route::get('/absensi/bulanan', [AbsensiController::class, 'bulanan'])
            ->name('admin.absensi.bulanan');

        Route::get(
            '/absensi/export/excel',
            [AbsensiController::class, 'exportExcel']
        )->name('admin.absensi.excel');

        Route::get(
            '/absensi/export/pdf',
            [AbsensiController::class, 'exportPdf']
        )->name('admin.absensi.pdf');

        // =====================================================
        // EXPORT LAPORAN PDF
        // =====================================================
        Route::get('/laporan/pdf', [AbsensiController::class, 'exportLaporanPdf'])->name('admin.laporan.pdf');
    });



    // =====================================================
    // HRD
    // =====================================================
    Route::middleware(['role:hrd'])->prefix('hrd')->group(function () {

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
    Route::middleware(['role:manager'])
        ->prefix('manager')
        ->group(function () {
            // dashboard
            Route::get('/dashboard', function () {
                $totalPegawai = User::role('pegawai')->count();

                $hadirHariIni = Absensi::whereDate('created_at', now())->count();

                $pendingCuti = Cuti::where('status', 'pending')->count();

                $totalAbsensi = Absensi::count();

                return view('manager.dashboard', compact('totalPegawai', 'hadirHariIni', 'pendingCuti', 'totalAbsensi'));
            })->name('manager.dashboard');

            // approval cuti
            Route::get('/cuti', [CutiController::class, 'index'])->name('manager.cuti.index');

            Route::get('/cuti/{id}/approve', [CutiController::class, 'approve'])
                ->name('cuti.approve');

            Route::get('/cuti/{id}/reject', [CutiController::class, 'reject'])
                ->name('cuti.reject');

            // MONITORING ABSENSI
            Route::get('/absensi', [AbsensiController::class, 'harian'])
                ->name('absensi.harian');
            Route::get('/absensi/bulanan', [AbsensiController::class, 'bulanan'])
                ->name('absensi.bulanan');

            // EXPORT LAPORAN PDF
            Route::get('/laporan/pdf', [AbsensiController::class, 'exportLaporanPdf'])->name('manager.laporan.pdf');
        });



    // =====================================================
    // PEGAWAI
    // =====================================================
    Route::middleware(['role:pegawai'])
        ->prefix('pegawai')
        ->group(function () {
            // dashboard
            Route::get('/dashboard', function () {

                $totalCuti = Cuti::where('user_id', auth()->id())->count();

                return view(
                    'Pegawai.dashboard',
                    compact('totalCuti')
                );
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
            // DATA ABSENSI
            Route::get('/absensi', [AbsensiController::class, 'index'])
                ->name('pegawai.absensi.index');


            // FORM ABSEN
            Route::get('/absensi/create', [AbsensiController::class, 'create'])
                ->name('pegawai.absensi.create');


            // SIMPAN ABSEN
            Route::post('/absensi/store', [AbsensiController::class, 'store'])
                ->name('pegawai.absensi.store');
        });
});



require __DIR__ . '/auth.php';
