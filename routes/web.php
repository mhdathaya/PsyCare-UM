<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DiagnosaController;
use App\Http\Controllers\FrontEndController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SrqPertanyaanController;
use App\Http\Controllers\Admin\CopingStrategyController;
use App\Http\Controllers\Admin\SkoringPsikometrikController;
use App\Http\Controllers\Admin\HasilSkriningController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PengaturanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/logout', [AuthController::class, 'logout']);

Route::post('/diagnosa/skrining', [DiagnosaController::class, 'processSrq'])->name('diagnosa.skrining');

Route::get('/', [FrontEndController::class, 'index']);
Route::get('/about', [FrontEndController::class, 'tentang']);
Route::get('/analisis', [FrontEndController::class, 'analisis']);
Route::get('/contact', [FrontEndController::class, 'kontak']);
Route::post('/hasil', [FrontEndController::class, 'hasil']);

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->name('login.store');

    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('logout', [LoginController::class, 'logout'])->name('logout');

        Route::resource('srq-pertanyaan', SrqPertanyaanController::class)->parameters(['srq-pertanyaan' => 'gejala'])->except(['show']);
        Route::resource('coping-strategies', CopingStrategyController::class)->except(['show']);
        Route::get('skoring-psikometrik', [SkoringPsikometrikController::class, 'index'])->name('skoring-psikometrik.index');

        Route::get('hasil-skrining', [HasilSkriningController::class, 'index'])->name('hasil-skrining.index');
        Route::get('hasil-skrining/{hasil_diagnosa}', [HasilSkriningController::class, 'show'])->name('hasil-skrining.show');
        Route::delete('hasil-skrining/{hasil_diagnosa}', [HasilSkriningController::class, 'destroy'])->name('hasil-skrining.destroy');

        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/export', [LaporanController::class, 'exportCsv'])->name('laporan.export');

        Route::get('pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan.edit');
        Route::put('pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
    });
});
