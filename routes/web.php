<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Product; // <-- tambahin ini

Route::get('/', function () {
    $products = Product::all(); // ambil data produk
    return view('welcome', compact('products')); // kirim ke welcome
});

Route::middleware('auth')->group(function () {
    // Dashboard langsung ke ProductController@index
    Route::get('/dashboard', [ProductController::class, 'index'])
        ->middleware(['auth', 'verified'])
        ->name('dashboard');

    // Resource untuk produk
    Route::resource('products', ProductController::class);

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
