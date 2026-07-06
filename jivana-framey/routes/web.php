<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrameController;
use App\Models\Frame;
use App\Http\Controllers\EditedPhotoController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {

        $frames = Frame::latest()->take(3)->get();

        return view('dashboard.index', compact('frames'));

    })->name('dashboard');

    // Semua user bisa melihat gallery
    Route::get('/frames', [FrameController::class, 'index'])
        ->name('frames.index');

    // Semua user bisa menggunakan frame
    Route::get('/frames/{frame}/use', [FrameController::class, 'use'])
        ->name('frames.use');

    Route::post('/edited-photo/save', [EditedPhotoController::class, 'store'])
        ->middleware('auth')
        ->name('edited-photo.store');

    Route::get('/my-photos', [EditedPhotoController::class, 'index'])
        ->middleware('auth')
        ->name('edited-photo.index');


});

// Khusus Admin
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/frames/create', [FrameController::class, 'create'])
        ->name('frames.create');

    Route::post('/frames', [FrameController::class, 'store'])
        ->name('frames.store');

    Route::get('/frames/{frame}/edit', [FrameController::class, 'edit'])
        ->name('frames.edit');

    Route::put('/frames/{frame}', [FrameController::class, 'update'])
        ->name('frames.update');

    Route::delete('/frames/{frame}', [FrameController::class, 'destroy'])
        ->name('frames.destroy');

});

require __DIR__ . '/auth.php';