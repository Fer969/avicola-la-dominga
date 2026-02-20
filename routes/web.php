<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FileController;
use Illuminate\Support\Facades\Route;

// Rutas Públicas
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/germinga', function () {
    return view('germinga');
})->name('germinga');

Route::get('/pqrs', function () {
    return view('pqrs');
})->name('pqrs');

Route::get('/privacidad', function () {
    return view('policy');
})->name('policy');

// Rutas Protegidas (Requieren Login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Gestión de Archivos para Personal Autorizado
    Route::get('/archivos-autorizados', [FileController::class, 'index'])->name('files.index');
    Route::get('/archivos-autorizados/descargar/{filename}', [FileController::class, 'download'])->name('files.download');
    Route::post('/archivos-autorizados/solicitar-acceso', [FileController::class, 'requestAccess'])->name('files.request-access');
});

require __DIR__.'/auth.php';
