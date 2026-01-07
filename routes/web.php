<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\ImportController::class, 'show'])->name('import.show');
Route::get('/gallery', [App\Http\Controllers\ImportController::class, 'gallery'])->name('gallery');
Route::post('/import', [App\Http\Controllers\ImportController::class, 'store'])->name('import.store');
Route::get('/import/status/{jobId}', [App\Http\Controllers\ImportController::class, 'status'])->name('import.status');
Route::post('/upload', [App\Http\Controllers\UploadController::class, 'store'])->name('upload.store');
