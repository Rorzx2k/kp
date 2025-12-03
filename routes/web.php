<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanObatController;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;

Route::get('/', [LoginController::class, 'showLogin'])->name('login');
Route::post('/', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');





Route::middleware(['auth'])->group(function()
{
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/dashboard/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi/add/{id}', [TransaksiController::class, 'addToCart'])->name('transaksi.add');
    Route::post('/transaksi/update/{id}', [TransaksiController::class, 'updateCart'])->name('transaksi.update');
    Route::delete('/transaksi/remove/{id}', [TransaksiController::class, 'removeFromCart'])->name('transaksi.remove');
    Route::post('/transaksi/checkout', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/print/{id}', [TransaksiController::class, 'print'])->name('transaksi.print');


});

Route::middleware(['auth', 'checkrole:apoteker'])->get('/apoteker', function(){
    return view('apoteker.dashboard')->name('dashboard.apoteker');
});

Route::middleware(['auth', 'checkrole:pegawai'])->get('/pegawai', function(){
    return view('pegawai.dashboard');
});

Route::resource('obat', ObatController::class);

Route::resource('users', UserController::class);


Route::get('obat/{obat}/stok', [StokController::class, 'index'])->name('stok.index');
Route::get('obat/{obat}/stok/create', [StokController::class, 'create'])->name('stok.create');
Route::post('obat/{obat}/stok', [StokController::class, 'store'])->name('stok.store');
Route::delete('stok/{stok}', [StokController::class, 'destroy'])->name('stok.destroy');


Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/print', [LaporanController::class, 'print'])->name('laporan.print');
Route::get('/laporan/obat-kadaluwarsa', [LaporanObatController::class, 'index'])->name('laporan.obat.kadaluwarsa');
Route::get('/laporan/obat-kadaluwarsa/print', [LaporanObatController::class, 'printLaporanObat'])->name('laporan.obat.print');