<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClasseController;

Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/classes/create', [ClasseController::class, 'create'])->name('classes.create');
    Route::post('/classes', [ClasseController::class, 'store'])->name('classes.store');
});

Route::get('/', function () {
    return view('welcome');
});
