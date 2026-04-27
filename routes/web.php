<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\BukuController;
use App\Http\Controllers\Frontend\PeminjamanController;
use App\Http\Controllers\Frontend\PengembalianController;
use App\Http\Controllers\Frontend\DendaController;

/*
|--------------------------------------------------------------------------
| REDIRECT AWAL
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| PROTECTED (HARUS LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [HomeController::class, 'index'])
        ->name('dashboard');

    // CRUD
    Route::resource('buku', BukuController::class);
    Route::resource('peminjaman', PeminjamanController::class);
    Route::resource('pengembalian', PengembalianController::class);

    // DENDA
    Route::get('/denda', [DendaController::class, 'index'])->name('denda.index');
    Route::delete('/denda/{id}', [DendaController::class, 'destroy'])->name('denda.destroy');
    Route::put('/denda/{id}/bayar', [DendaController::class, 'bayar'])->name('denda.bayar');
});