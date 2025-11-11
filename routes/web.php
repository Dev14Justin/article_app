<?php

use App\Http\Controllers\Produitcontroller;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/ajout', [Produitcontroller::class, 'create']);
Route::post('/ajout', [Produitcontroller::class, 'store'])->name('produit.store');
Route::get('/listeproduit', [Produitcontroller::class, 'index'])->name('produit.index');
Route::get('/produit/{id}', [Produitcontroller::class, 'show'])->name('produit.show');
Route::get('/modifier/{id}', [Produitcontroller::class, 'edit'])->name('produit.edit');
Route::put('/produit/{id}', [Produitcontroller::class, 'update'])->name('produit.update');
Route::delete('/produit{id}', [Produitcontroller::class, 'destroy'])->name('produit.destroy');

require __DIR__.'/auth.php';
