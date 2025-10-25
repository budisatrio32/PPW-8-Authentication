<?php

use App\Http\Controllers\PertandinganController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CobaController;
use App\Http\Controllers\AuthController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest routes (untuk user yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Protected routes (untuk user yang sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/home', function () {
        return view('welcome');
    })->name('home');
    
    Route::get('/choose-liga', function () {
        return view('chooseliga');
    })->name('pilihliga');
    
    Route::get('/schedule', [CobaController::class, 'schedule'])->name('jadwal');
    
    Route::get('/pertandingan', [PertandinganController::class, 'index'])->name('pertandingan.index');
    Route::get('/pertandingan/create', [PertandinganController::class, 'create'])->name('pertandingan.create');
    Route::post('/pertandingan', [PertandinganController::class, 'store'])->name('pertandingan.store');
    Route::get('/pertandingan/{id}/edit', [PertandinganController::class, 'edit'])->name('pertandingan.edit');
    Route::put('/pertandingan/{id}', [PertandinganController::class, 'update'])->name('pertandingan.update');
    Route::delete('/pertandingan/{id}', [PertandinganController::class, 'destroy'])->name('pertandingan.destroy');
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
