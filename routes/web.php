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

// Rutas para Líderes y Administradores (usando la clase completa del middleware para evitar errores)
Route::middleware(['auth', \Spatie\Permission\Middleware\RoleMiddleware::class . ':Admin|Administrador|Líder'])->group(function () {
    // Gestión de archivos
    Route::get('/files/upload', [FileController::class, 'create'])->name('files.create');
    Route::post('/files', [FileController::class, 'store'])->name('files.store');

    // Gestión de miembros
    Route::get('/membros/{membro}/edit', [MembroController::class, 'edit'])->name('membros.edit');
    Route::put('/membros/{membro}', [MembroController::class, 'update'])->name('membros.update');
});

// Rutas para la gestión de usuarios (CRUD completo para Admins, usando la clase completa del middleware)
Route::middleware(['auth', 'verified', \Spatie\Permission\Middleware\RoleMiddleware::class . ':Admin|Administrador'])->group(function () {
    Route::resource('users', \App\Http\Controllers\UserController::class)->except([
        'show' // El método show no es necesario por ahora
    ]);
});

require __DIR__.'/auth.php';
