<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\CommunityFormController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\MembroController;
use App\Http\Controllers\PrayerRequestController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\PrivateResponse;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\RoleMiddleware;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

Route::middleware(['auth', PrivateResponse::class])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/membros', [MembroController::class, 'index'])->name('membros.index');
    Route::get('/membros/{membro}/foto', [MembroController::class, 'photo'])->name('membros.photo');
    Route::get('/comunicados', [AnnouncementController::class, 'index'])->name('announcements.index');

    Route::get('/formularios', [CommunityFormController::class, 'index'])->name('forms.index');
    Route::get('/formularios/novo', [CommunityFormController::class, 'create'])->name('forms.create');
    Route::post('/formularios', [CommunityFormController::class, 'store'])->name('forms.store');
    Route::get('/formularios/arquivos/{attachment}', [CommunityFormController::class, 'attachment'])->name('forms.attachment');
    Route::get('/formularios/arquivos/{attachment}/visualizar', [CommunityFormController::class, 'preview'])->name('forms.preview');
    Route::get('/formularios/arquivos/{attachment}/download', [CommunityFormController::class, 'download'])->name('forms.download');
    Route::get('/formularios/{form}/editar', [CommunityFormController::class, 'edit'])->name('forms.edit');
    Route::put('/formularios/{form}', [CommunityFormController::class, 'update'])->name('forms.update');
    Route::get('/formularios/{form}/respostas', [CommunityFormController::class, 'responses'])->name('forms.responses');
    Route::get('/formularios/{form}/exportar', [CommunityFormController::class, 'export'])->name('forms.export');
    Route::post('/formularios/{form}/responder', [CommunityFormController::class, 'submit'])->name('forms.submit');
    Route::delete('/formularios/{form}', [CommunityFormController::class, 'destroy'])->name('forms.destroy');
    Route::get('/formularios/{form}', [CommunityFormController::class, 'show'])->name('forms.show');

    Route::get('/oracao', [PrayerRequestController::class, 'index'])->name('prayers.index');
    Route::get('/oracao/novo', [PrayerRequestController::class, 'create'])->name('prayers.create');
    Route::post('/oracao', [PrayerRequestController::class, 'store'])->name('prayers.store');
    Route::get('/oracao/{prayer}/editar', [PrayerRequestController::class, 'edit'])->name('prayers.edit');
    Route::put('/oracao/{prayer}', [PrayerRequestController::class, 'update'])->name('prayers.update');
    Route::patch('/oracao/{prayer}/situacao', [PrayerRequestController::class, 'status'])->name('prayers.status');
    Route::post('/oracao/{prayer}/orando', [PrayerRequestController::class, 'support'])->name('prayers.support');
    Route::delete('/oracao/{prayer}', [PrayerRequestController::class, 'destroy'])->name('prayers.destroy');

    Route::get('/materiais', [FileController::class, 'index'])->name('files.index');
    Route::get('/files/upload', [FileController::class, 'create'])->name('files.create');
    Route::post('/files', [FileController::class, 'store'])->name('files.store');
    Route::get('/materiais/{file}', [FileController::class, 'show'])->name('files.show');
    Route::get('/materiais/{file}/download', [FileController::class, 'download'])->name('files.download');
    Route::get('/materiais/{file}/visualizar', [FileController::class, 'preview'])->name('files.preview');
    Route::delete('/materiais/{file}', [FileController::class, 'destroy'])->name('files.destroy');
});

Route::middleware(['auth', PrivateResponse::class, RoleMiddleware::class.':Admin|Administrador|Líder|Lider'])->group(function () {
    Route::get('/comunicados/novo', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/comunicados', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/comunicados/{announcement}/editar', [AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/comunicados/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/comunicados/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    Route::get('/membros/{membro}/edit', [MembroController::class, 'edit'])->name('membros.edit');
    Route::get('/membros/novo', [MembroController::class, 'create'])->name('membros.create');
    Route::post('/membros', [MembroController::class, 'store'])->name('membros.store');
    Route::put('/membros/{membro}', [MembroController::class, 'update'])->name('membros.update');
    Route::post('/membros/toggle-view', [MembroController::class, 'toggleView'])->name('membros.toggleView');
    Route::get('/membros/excluidos', [MembroController::class, 'excluidos'])->name('membros.excluidos');
    Route::post('/membros/{membro}/exclude', [MembroController::class, 'exclude'])->name('membros.exclude');
    Route::post('/membros/{membro}/restore', [MembroController::class, 'restore'])->withTrashed()->name('membros.restore');
});

Route::middleware(['auth', PrivateResponse::class, RoleMiddleware::class.':Admin|Administrador'])->group(function () {
    Route::resource('users', App\Http\Controllers\UserController::class)->except('show');
});

require __DIR__.'/auth.php';
