<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TunggakanController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\PengeluaranController;

// ==================== PUBLIC ====================
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// ==================== REGISTER (BARU DITAMBAHKAN) ====================
Route::get('register', [AuthController::class, 'registerForm'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.action');

// Login & Logout
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'loginProses'])->name('loginProses');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');


// ==================== ADMIN ====================
Route::middleware(['auth', 'role:Admin'])->group(function () {
    // Dashboard admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User management
    Route::get('user', [UserController::class, 'index'])->name('user');
    Route::get('user/create', [UserController::class, 'create'])->name('userCreate');
    Route::post('user/store', [UserController::class, 'store'])->name('userStore');
    Route::get('user/edit/{id}', [UserController::class, 'edit'])->name('userEdit');
    Route::post('user/update/{id}', [UserController::class, 'update'])->name('userUpdate');
    Route::delete('user/destroy/{id}', [UserController::class, 'destroy'])->name('userDelete');

    // Master tunggakan
    Route::get('tunggakan', [TunggakanController::class, 'index'])->name('tunggakan');
    Route::get('tunggakan/create', [TunggakanController::class, 'create'])->name('tunggakanCreate');
    Route::post('tunggakan/store', [TunggakanController::class, 'store'])->name('tunggakanStore');

    // ==================== DATA PEMASUKAN ====================
    Route::get('pemasukan', [PemasukanController::class, 'index'])->name('pemasukan.index');
    Route::get('pemasukan/create', [PemasukanController::class, 'create'])->name('pemasukan.create');
    Route::post('pemasukan/store', [PemasukanController::class, 'store'])->name('pemasukan.store');
    Route::get('pemasukan/edit/{id}', [PemasukanController::class, 'edit'])->name('pemasukan.edit');
    Route::put('/pemasukan/update/{id}', [PemasukanController::class, 'update'])->name('pemasukan.update');
    Route::delete('pemasukan/destroy/{id}', [PemasukanController::class, 'destroy'])->name('pemasukan.destroy');

    // Export Excel Pemasukan
    Route::get('pemasukan/export', [PemasukanController::class, 'exportExcel'])->name('pemasukan.export');

    // Export PDF Pemasukan
    Route::get('pemasukan/export-pdf', [PemasukanController::class, 'exportPdf'])->name('pemasukan.exportPdf');

    // ==================== DATA PENGELUARAN ====================
    Route::get('pengeluaran', [PengeluaranController::class, 'index'])->name('pengeluaran.index');
    Route::get('pengeluaran/create', [PengeluaranController::class, 'create'])->name('pengeluaran.create');
    Route::post('pengeluaran/store', [PengeluaranController::class, 'store'])->name('pengeluaran.store');
    Route::get('pengeluaran/edit/{id}', [PengeluaranController::class, 'edit'])->name('pengeluaran.edit');
    Route::put('pengeluaran/update/{id}', [PengeluaranController::class, 'update'])->name('pengeluaran.update');
    Route::delete('pengeluaran/destroy/{id}', [PengeluaranController::class, 'destroy'])->name('pengeluaran.destroy');

    // Export Excel Pengeluaran
    Route::get('pengeluaran/export', [PengeluaranController::class, 'exportExcel'])->name('pengeluaran.exportExcel');

    // Export PDF Pengeluaran
    Route::get('pengeluaran/export-pdf', [PengeluaranController::class, 'exportPdf'])->name('pengeluaran.exportPdf');
});

// ==================== SISWA ====================
Route::middleware(['auth', 'role:Siswa'])->group(function () {
    Route::get('/dashboard-siswa', [SiswaController::class, 'dashboard'])->name('dashboardSiswa');
    Route::get('/tunggakan-siswa', [SiswaController::class, 'tunggakan'])->name('tunggakanSiswa');
    Route::get('/tunggakan-siswa/pdf', [SiswaController::class, 'tunggakanPdf'])->name('tunggakanSiswa.pdf');
});
