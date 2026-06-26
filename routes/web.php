<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DocumentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/shared/{token}', [DocumentController::class, 'shared'])
    ->name('documents.shared');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DocumentController::class, 'index'])
        ->name('dashboard');

    Route::post('/documents', [DocumentController::class, 'store'])
        ->name('documents.store');

    Route::get('/documents/{id}', [DocumentController::class, 'show'])
        ->name('documents.show');

    Route::post('/documents/{id}/update', [DocumentController::class, 'update'])
        ->name('documents.update');

    Route::post('/documents/{id}/title', [DocumentController::class, 'updateTitle'])
        ->name('documents.title');

    Route::delete('/documents/{id}', [DocumentController::class, 'destroy'])
        ->name('documents.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';