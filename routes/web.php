<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PeralatanLabController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PeralatanLabController::class, 'publicIndex'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/peralatan/export-pdf', [PeralatanLabController::class, 'exportPdf'])->name('peralatan.pdf');
    Route::resource('peralatan', PeralatanLabController::class);
});