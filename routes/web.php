<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisObatController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:admin'])->group(function () {

    Route::resource('jenis-obat', JenisObatController::class);
    Route::resource('obat', ObatController::class);

    Route::resource('transaksi', TransaksiController::class)
        ->only(['index','create','store','show']);

    Route::prefix('laporan')->group(function () {

        Route::get('/harian', [LaporanController::class, 'harian'])->name('laporan.harian');
        Route::get('/bulanan', [LaporanController::class, 'bulanan'])->name('laporan.bulanan');
        Route::get('/laba-rugi', [LaporanController::class, 'labaRugi'])->name('laporan.labarugi');
        Route::get('/produk', [LaporanController::class, 'produk'])->name('laporan.produk');

        Route::get('/harian/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
        Route::get('/bulanan/excel', [LaporanController::class, 'exportBulananExcel'])->name('laporan.bulanan.excel');

    });
    
    Route::get('/transaksi/cetak/{id}', [TransaksiController::class, 'cetakPdf'])->name('transaksi.cetak');
    
    });
    /*
    |--------------------------------------------------------------------------
    | SEMUA USER LOGIN
    |--------------------------------------------------------------------------
    */
    
    Route::middleware(['auth'])->group(function () {
    
           Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
          Route::resource('jenis-obat', JenisObatController::class)
            ->only(['index', 'show']);
        Route::resource('obat', ObatController::class)
            ->only(['index', 'show']);
    
        Route::get('/products', function () {
            return view('products.index');
        });
    
        Route::get('/edukasi', function () {
            return view('pages.edukasi');
        });
    
        Route::get('/sejarah', function () {
            return view('pages.sejarah');
        });
    
    });