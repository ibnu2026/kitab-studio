<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KitabController;
use App\Http\Controllers\AuthController;

Route::middleware('auth')->group(function () {

    Route::get(
        '/',
        [KitabController::class,'index']
    );

    Route::post(
        '/upload',
        [KitabController::class,'upload']
    )->name('upload');

});

Route::get('/download/{file}', function ($file) {

    $path = storage_path('app/output/' . $file);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->download($path);

})->name('download');

Route::get(
    '/login',
    [AuthController::class,'loginForm']
)->name('login');

Route::post(
    '/login',
    [AuthController::class,'login']
);

Route::post(
    '/logout',
    [AuthController::class,'logout']
)->name('logout');

Route::delete(
    '/kitab/{kitab}',
    [KitabController::class, 'destroy']
)->name('kitab.destroy');

Route::get('/upload-form', function () {
    return view('upload');
})->name('upload.form')->middleware('auth');

Route::get('/riwayat', [KitabController::class, 'riwayat'])
    ->name('riwayat')
    ->middleware('auth');

Route::get('/success/{file}', function ($file) {
    return view('success', ['file' => $file]);
})->name('success')->middleware('auth');

Route::get('/profile', function () {
    return view('profile');
})->name('profile')->middleware('auth');

Route::post('/profile/update', [KitabController::class, 'updateProfile'])
    ->name('profile.update');