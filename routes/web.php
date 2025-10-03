<?php

use App\Http\Controllers\PertandinganController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CobaController;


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

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/choose-liga', function () {
    return view('chooseliga');  // atau view('pages.chooseliga')
})->name('pilihliga');

Route::get('/schedule', [App\Http\Controllers\CobaController::class, 'schedule'
])->name('jadwal');

Route::get('/pertandingan', [PertandinganController::class, 'index'])->name('pertandingan.index');

Route::get('/pertandingan/create', [PertandinganController::class, 'create'])->name('pertandingan.create');
Route::post('/pertandingan', [PertandinganController::class, 'store'])->name('pertandingan.store');

// Routes untuk edit dan delete pertandingan
Route::get('/pertandingan/{id}/edit', [PertandinganController::class, 'edit'])->name('pertandingan.edit');
Route::put('/pertandingan/{id}', [PertandinganController::class, 'update'])->name('pertandingan.update');
Route::delete('/pertandingan/{id}', [PertandinganController::class, 'destroy'])->name('pertandingan.destroy');
