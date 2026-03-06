<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MatkulController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/matkul', [MatkulController::class, 'index'])->name('matkul.index');
Route::post('/matkul', [MatkulController::class, 'store'])->name('matkul.store');
Route::put('/matkul/{id}', [MatkulController::class, 'update'])->name('matkul.update');
Route::delete('/matkul/{id}', [MatkulController::class, 'destroy'])->name('matkul.destroy');
