<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiswaController;

Route::get('/', function() {
    return view('welcome');
});

Route::get('/register', [AuthController::class, 'viewRegister'])->name('register.form');
Route::post('/register', [AuthController::class, 'registerProcess'])->name('register');

Route::get('/login', [AuthController::class, 'viewLogin'])->name('login');
Route::post('/login', [AuthController::class, 'loginProcess'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->group(function() {
    Route::prefix('admin')->group(function() {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/transaksi', [AdminController::class, 'index'])->name('admin.transaksi.index');
        Route::get('/transaksi/{id}', [AdminController::class, 'show'])->name('admin.transaksi.show');
        Route::get('/transaksi/{id}/edit', [AdminController::class, 'edit'])->name('admin.transaksi.edit');
        Route::put('/transaksi/{id}/', [AdminController::class, 'update'])->name('admin.transaksi.update');
        Route::delete('/transaksi/delete/{id}', [AdminController::class, 'destroy'])->name('admin.transaksi.destroy');

        Route::get('/category', [AdminController::class, 'categoryIndex'])->name('admin.category.index');
        Route::post('/category/create', [AdminController::class, 'categoryStore'])->name('admin.category.store');
        Route::put('/category/{id}', [AdminController::class, 'categoryUpdate'])->name('admin.category.update');
        Route::delete('/category/delete/{id}', [AdminController::class, 'categoryDestroy'])->name('admin.category.destroy');


        Route::get('/feedback', [AdminController::class, 'feedbackIndex'])->name('admin.feedback.index');
    });
});

Route::middleware(['auth', 'role:siswa'])->group(function() {
    Route::prefix('siswa')->group(function() {
        Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('siswa.dashboard');
        Route::get('/transaksi', [SiswaController::class, 'index'])->name('siswa.transaksi.index');
        Route::get('/transaksi/create', [SiswaController::class, 'create'])->name('siswa.transaksi.create');
        Route::post('/transaksi/create', [SiswaController::class, 'store'])->name('siswa.transaksi.store');
        Route::delete('/transaksi/delete/{id}', [SiswaController::class, 'destroy'])->name('siswa.transaksi.destroy');
        Route::get('/transaksi/{id}', [SiswaController::class, 'show'])->name('siswa.transaksi.show');
        Route::get('/transaksi/{id}/edit', [SiswaController::class, 'edit'])->name('siswa.transaksi.edit');
        Route::put('/transaksi/{id}/', [SiswaController::class, 'update'])->name('siswa.transaksi.update');

        Route::get('/feedback', [SiswaController::class, 'feedbackIndex'])->name('siswa.feedback.index');
        Route::put('/feedback/{id}', [SiswaController::class, 'feedbackUpdate'])->name('siswa.feedback.update');
    });
});