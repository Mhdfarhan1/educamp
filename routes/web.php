<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LombaController;
use App\Http\Controllers\PanitiaController;
use App\Http\Controllers\CountdownController;
use App\Http\Controllers\PesertaLombaController;
use App\Http\Controllers\Panitia\PesertaVerifikasiController;
use App\Http\Controllers\Peserta\RiwayatPendaftaranController;
use App\Http\Controllers\Panitia\PenilaianController;
use App\Http\Controllers\Panitia\BatasLulusController;
use App\Http\Controllers\Panitia\SertifikatController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/educhamp', [CountdownController::class, 'showActive']);

// Rute Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Register Peserta
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// =======================
// RUTE ADMIN
Route::middleware(['auth:admin', RoleMiddleware::class . ':admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::resource('lomba', LombaController::class);
        Route::resource('panitia', PanitiaController::class);
        Route::resource('countdown', CountdownController::class);

        Route::get('peserta', [\App\Http\Controllers\PesertaController::class, 'index'])->name('peserta.index');
        Route::delete('peserta/{id}', [\App\Http\Controllers\PesertaController::class, 'destroy'])->name('peserta.destroy');
    });

// =======================
// RUTE PANITIA
Route::middleware(['auth:panitia', RoleMiddleware::class . ':panitia'])
    ->prefix('panitia')
    ->name('panitia.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('panitia.dashboard');
        })->name('dashboard');

        // Resource peserta verifikasi
        Route::resource('peserta', PesertaVerifikasiController::class);

        // Resource penilaian
        Route::resource('penilaian', PenilaianController::class);

        // Resource batas lulus
        // ->parameters() memastikan route model binding memakai 'batas_lulus' sebagai parameter
        Route::resource('batas-lulus', BatasLulusController::class)
            ->parameters([
                'batas-lulus' => 'batas_lulus'
            ]);

        // Resource sertifikat
        Route::resource('sertifikat', SertifikatController::class);

    });

// =======================
// RUTE PESERTA
Route::middleware(['auth:peserta', RoleMiddleware::class . ':peserta'])
    ->prefix('peserta')
    ->name('peserta.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('peserta.dashboard');
        })->name('dashboard');


        
        // Route riwayat pendaftaran peserta
        Route::get('riwayat', [RiwayatPendaftaranController::class, 'index'])->name('riwayat.index');

         // Resource untuk pendaftaran lomba
        Route::resource('pendaftaran', PesertaLombaController::class);
        
    });
