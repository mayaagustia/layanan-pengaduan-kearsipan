<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminJenisLayananController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicComplaintController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicComplaintController::class, 'home'])->name('home');
Route::get('/tentang', [PublicComplaintController::class, 'tentang'])->name('tentang');
Route::get('/pengaduan', [PublicComplaintController::class, 'pengaduan'])->name('pengaduan');
Route::post('/pengaduan', [PublicComplaintController::class, 'store'])->name('pengaduan.store')->middleware('throttle:10,1');
Route::get('/pengaduan/{ticket}/berhasil', [PublicComplaintController::class, 'success'])->name('pengaduan.success');
Route::get('/cek-status', [PublicComplaintController::class, 'cekStatus'])->name('cek-status');
Route::post('/cek-status', [PublicComplaintController::class, 'statusCheck'])->name('pengaduan.status');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/data', [DashboardController::class, 'data'])->name('dashboard.data');
Route::get('/survei/{token}', [App\Http\Controllers\SurveyController::class, 'show'])->name('survei.show');
Route::post('/survei/{token}', [App\Http\Controllers\SurveyController::class, 'store'])->name('survei.store');
Route::get('/survei/{token}/terima-kasih', [App\Http\Controllers\SurveyController::class, 'thanks'])->name('survei.thanks');

Route::middleware('auth')->group(function () {
    Route::prefix('admin')->middleware('role')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminIndex'])->name('dashboard');

        Route::get('/dashboard/data', [DashboardController::class, 'data'])->name('dashboard.data');

        Route::get('/visualisasi', [DashboardController::class, 'visualizationIndex'])->name('visualisasi');

        Route::get('/visualisasi/data', [DashboardController::class, 'visualizationData'])->name('visualisasi.data');

        Route::get('/pengaduan', [App\Http\Controllers\AdminPengaduanController::class, 'index'])
            ->name('pengaduan.index');

        Route::get('/pengaduan/{pengaduan}', [App\Http\Controllers\AdminPengaduanController::class, 'show'])
            ->name('pengaduan.show');

        Route::get('/pengaduan/{pengaduan}/lampiran/{lampiran}', [App\Http\Controllers\AdminPengaduanController::class, 'downloadAttachment'])
            ->name('pengaduan.lampiran.download');

        Route::post('/pengaduan/{pengaduan}/status', [App\Http\Controllers\AdminPengaduanController::class, 'updateStatus'])
            ->name('pengaduan.update-status');

        Route::prefix('jenis-layanan')->name('jenis-layanan.')->group(function () {
            Route::get('/', [AdminJenisLayananController::class, 'index'])->name('index');
            Route::post('/', [AdminJenisLayananController::class, 'store'])->name('store');
            Route::get('/{jenisLayanan}/edit', [AdminJenisLayananController::class, 'edit'])->name('edit');
            Route::put('/{jenisLayanan}', [AdminJenisLayananController::class, 'update'])->name('update');
            Route::delete('/{jenisLayanan}', [AdminJenisLayananController::class, 'destroy'])->name('destroy');
        });
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
