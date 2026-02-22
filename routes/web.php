<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\RecipeController as AdminRecipeController;
use Illuminate\Support\Facades\Route;

// ========== PORTAL PÚBLICO ==========

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/productos', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/productos/{product:slug}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/recetas', [RecipeController::class, 'index'])->name('recipes.index');
Route::get('/recetas/{recipe:slug}', [RecipeController::class, 'show'])->name('recipes.show');

Route::get('/germinga', function () {
    return view('germinga');
})->name('germinga');

Route::get('/contacto', function () {
    return view('contact');
})->name('contact');

Route::post('/contacto', [InquiryController::class, 'store'])->name('inquiry.store');
Route::post('/contacto/json', [InquiryController::class, 'storeJson'])->name('inquiry.store.json');

Route::get('/pqrs', function () {
    return view('pqrs');
})->name('pqrs');

Route::post('/pqrs', [InquiryController::class, 'storePqrs'])->name('inquiry.store.pqrs');

Route::get('/cotizacion', [QuoteController::class, 'form'])->name('quote.form');
Route::post('/cotizacion', [QuoteController::class, 'store'])->name('quote.store');

Route::get('/privacidad', function () {
    return view('policy');
})->name('policy');

// ========== PORTAL CLIENTE (auth) ==========

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/archivos-autorizados', [FileController::class, 'index'])->name('files.index');
    Route::get('/archivos-autorizados/descargar/{filename}', [FileController::class, 'download'])->name('files.download');
    Route::post('/archivos-autorizados/solicitar-acceso', [FileController::class, 'requestAccess'])->name('files.request-access');
});

// ========== PANEL ADMIN (auth + admin) ==========

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    Route::resource('products', AdminProductController::class)->except(['show']);
    Route::resource('orders', AdminOrderController::class);
    Route::resource('inquiries', AdminInquiryController::class)->except(['create', 'store']);
    Route::resource('recipes', AdminRecipeController::class)->except(['show']);
});

require __DIR__.'/auth.php';
