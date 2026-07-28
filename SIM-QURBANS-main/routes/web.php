<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistribusiController;
use App\Http\Controllers\HewanQurbanController;
use App\Http\Controllers\PenimbanganController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ShohibulController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Route utama aplikasi QurbanKu
| Semua route dikelompokkan berdasarkan autentikasi
|--------------------------------------------------------------------------
*/

// Redirect halaman utama ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest routes
// Hanya dapat diakses ketika pengguna belum login
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});


// Authenticated routes
// Semua route di bawah memerlukan login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Hewan Qurban
    |--------------------------------------------------------------------------
    */

    Route::get('/hewan-qurban', [HewanQurbanController::class, 'index'])
        ->name('hewan-qurban.index');

    Route::post('/hewan-qurban', [HewanQurbanController::class, 'store'])
        ->name('hewan-qurban.store');

    Route::put('/hewan-qurban/{hewanQurban}', [HewanQurbanController::class, 'update'])
        ->name('hewan-qurban.update');

    Route::delete('/hewan-qurban/{hewanQurban}', [HewanQurbanController::class, 'destroy'])
        ->name('hewan-qurban.destroy');


    /*
    |--------------------------------------------------------------------------
    | Penimbangan Daging
    |--------------------------------------------------------------------------
    */

    Route::get('/penimbangan', [PenimbanganController::class, 'index'])
        ->name('penimbangan.index');

    Route::post('/penimbangan', [PenimbanganController::class, 'store'])
        ->name('penimbangan.store');

    Route::put('/penimbangan/{log}', [PenimbanganController::class, 'update'])
        ->name('penimbangan.update');

    Route::delete('/penimbangan/{log}', [PenimbanganController::class, 'destroy'])
        ->name('penimbangan.destroy');


    /*
    |--------------------------------------------------------------------------
    | Warga Penerima Daging
    |--------------------------------------------------------------------------
    */

    Route::get('/warga', [WargaController::class, 'index'])
        ->name('warga.index');

    Route::post('/warga', [WargaController::class, 'store'])
        ->name('warga.store');

    Route::post('/warga/import', [WargaController::class, 'importCsv'])->name('warga.import');
    
    Route::put('/warga/{warga}', [WargaController::class, 'update'])
        ->name('warga.update');

    Route::delete('/warga/{warga}', [WargaController::class, 'destroy'])
        ->name('warga.destroy');


    /*
    |--------------------------------------------------------------------------
    | Shohibul Qurban
    |--------------------------------------------------------------------------
    */

    Route::get('/shohibul', [ShohibulController::class, 'index'])
        ->name('shohibul.index');

    Route::post('/shohibul', [ShohibulController::class, 'store'])
        ->name('shohibul.store');

    Route::put('/shohibul/{shohibul}', [ShohibulController::class, 'update'])
        ->name('shohibul.update');

    Route::delete('/shohibul/{shohibul}', [ShohibulController::class, 'destroy'])
        ->name('shohibul.destroy');


    /*
    |--------------------------------------------------------------------------
    | Distribusi
    |--------------------------------------------------------------------------
    */

    Route::get('/distribusi', [DistribusiController::class, 'index'])
        ->name('distribusi.index');

    Route::patch('/distribusi/warga/{warga}', [DistribusiController::class, 'updateWargaStatus'])
        ->name('distribusi.warga.update');

    Route::patch('/distribusi/shohibul/{shohibul}', [DistribusiController::class, 'updateShohibulStatus'])
        ->name('distribusi.shohibul.update');

    Route::delete('/distribusi/shohibul/{shohibul}/bukti', [DistribusiController::class, 'deleteBukti'])
        ->name('distribusi.shohibul.deleteBukti');


    /*
    |--------------------------------------------------------------------------
    | Kelola Pengguna
    |--------------------------------------------------------------------------
    */

    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');

    Route::post('/users', [UserController::class, 'store'])
        ->name('users.store');

    Route::put('/users/{user}', [UserController::class, 'update'])
        ->name('users.update');

    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->name('users.destroy');


    /*
    |--------------------------------------------------------------------------
    | Pengaturan Sistem
    |--------------------------------------------------------------------------
    */

    Route::get('/pengaturan', [SettingController::class, 'index'])
        ->name('pengaturan.index');

    Route::post('/pengaturan/logo', [SettingController::class, 'updateLogo'])
        ->name('pengaturan.logo.update');

    Route::delete('/pengaturan/logo', [SettingController::class, 'removeLogo'])
        ->name('pengaturan.logo.remove');

    Route::post('/pengaturan/warna', [SettingController::class, 'updateColors'])
        ->name('pengaturan.warna.update');

    Route::post('/pengaturan/warna/reset', [SettingController::class, 'resetColors'])
        ->name('pengaturan.warna.reset');
});