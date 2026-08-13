<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FileController; // Importa el nuevo controlador
use App\Http\Controllers\MembroController;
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
    Route::get('/materiais', [FileController::class, 'index'])->name('files.index');
    Route::get('/membros', [MembroController::class, 'index'])->name('membros.index');
});

// Rutas para la gestión de archivos
Route::middleware(['auth', 'role:Administrador|Líder'])->group(function () {
    Route::get('/files/upload', [FileController::class, 'create'])->name('files.create');
    Route::post('/files', [FileController::class, 'store'])->name('files.store');
    // Aquí se añadirán más rutas para listar, editar, eliminar, etc.
});

require __DIR__.'/auth.php';
