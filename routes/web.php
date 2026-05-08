<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

Route::get('/', [ProjectController::class, 'index']);

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [ProjectController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/create', [ProjectController::class, 'create']);

    Route::post('/store', [ProjectController::class, 'store']);

});

require __DIR__.'/auth.php';