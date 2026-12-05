<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FrameController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/editor', function () {
    return view('editor.index');
});

Route::get('/final-photo', function () {
    return view('final-photo.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('frames.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/frames', [FrameController::class, 'index'])
        ->name('frames.index');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::match(['GET', 'POST'], '/booth', function (\Illuminate\Http\Request $request) {
        if ($request->isMethod('POST')) {
            session(['selected_frame' => $request->input('frame')]);
        }

        return view('booth');
    })->name('booth');
});

require __DIR__ . '/auth.php';