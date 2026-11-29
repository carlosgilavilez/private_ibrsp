<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\MuralController;
use App\Http\Controllers\CommunityFormController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\MembroController;
use App\Http\Controllers\MemberViewController;
use App\Http\Controllers\PrayerRequestController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\PrivateResponse;
use App\Http\Middleware\PortalRole;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

Route::middleware(['auth', PrivateResponse::class])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/mural', [MuralController::class, 'index'])->name('wall.index');
    Route::get('/mural/{announcement}/imagem', [MuralController::class, 'image'])->whereNumber('announcement')->name('wall.image');
    Route::get('/calendario', CalendarController::class)->name('calendar.index');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/visualizacao/membro', [MemberViewController::class, 'start'])->name('member-view.start');
    Route::delete('/visualizacao/membro', [MemberViewController::class, 'stop'])->name('member-view.stop');

    Route::get('/membros', [MembroController::class, 'index'])->name('membros.index');
    Route::get('/membros/{membro}/foto', [MembroController::class, 'photo'])->name('membros.photo');
    Route::get('/comunicados', [AnnouncementController::class, 'index'])->name('announcements.index');

    Route::get('/atividades', [CommunityFormController::class, 'index'])->name('forms.index');
    Route::get('/atividades/novo', [CommunityFormController::class, 'create'])->name('forms.create');
    Route::post('/atividades', [CommunityFormController::class, 'store'])->name('forms.store');
    Route::get('/atividades/arquivos/{attachment}', [CommunityFormController::class, 'attachment'])->name('forms.attachment');
    Route::get('/atividades/arquivos/{attachment}/visualizar', [CommunityFormController::class, 'preview'])->name('forms.preview');
    Route::get('/atividades/arquivos/{attachment}/download', [CommunityFormController::class, 'download'])->name('forms.download');
    Route::get('/atividades/{form}/editar', [CommunityFormController::class, 'edit'])->name('forms.edit');
    Route::put('/atividades/{form}', [CommunityFormController::class, 'update'])->name('forms.update');
    Route::get('/atividades/{form}/respostas', [CommunityFormController::class, 'responses'])->name('forms.responses');
    Route::get('/atividades/{form}/exportar', [CommunityFormController::class, 'export'])->name('forms.export');
    Route::post('/atividades/{form}/responder', [CommunityFormController::class, 'submit'])->name('forms.submit');
    Route::delete('/atividades/{form}', [CommunityFormController::class, 'destroy'])->name('forms.destroy');
    Route::get('/atividades/{form}', [CommunityFormController::class, 'show'])->name('forms.show');

    // Preservar links antigos e formulários já abertos durante a atualização.
    Route::get('/formularios/{path?}', function (\Illuminate\Http\Request $request, ?string $path = null) {
        $destination = '/atividades'.($path ? '/'.$path : '');
        return redirect($destination.($request->getQueryString() ? '?'.$request->getQueryString() : ''));
    })->where('path', '.*');
    Route::post('/formularios', [CommunityFormController::class, 'store']);
    Route::put('/formularios/{form}', [CommunityFormController::class, 'update']);
    Route::post('/formularios/{form}/responder', [CommunityFormController::class, 'submit']);
    Route::delete('/formularios/{form}', [CommunityFormController::class, 'destroy']);

    Route::get('/oracao', [PrayerRequestController::class, 'index'])->name('prayers.index');
    Route::get('/oracao/recebidos', [PrayerRequestController::class, 'received'])->name('prayers.received');
    Route::get('/oracao/recebidos/imprimir', [PrayerRequestController::class, 'print'])->name('prayers.received.print');
    Route::get('/oracao/recebidos/pdf', [PrayerRequestController::class, 'pdf'])->name('prayers.received.pdf');
    Route::get('/oracao/imprimir', [PrayerRequestController::class, 'print'])->name('prayers.print');
    Route::get('/oracao/pdf', [PrayerRequestController::class, 'pdf'])->name('prayers.pdf');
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

Route::middleware(['auth', PrivateResponse::class, PortalRole::class.':Admin|Administrador|Líder|Lider'])->group(function () {
    Route::get('/mural/novo', [MuralController::class, 'create'])->name('wall.create');
    Route::post('/mural', [MuralController::class, 'store'])->name('wall.store');
    Route::get('/mural/{announcement}/editar', [MuralController::class, 'edit'])->name('wall.edit');
    Route::put('/mural/{announcement}', [MuralController::class, 'update'])->name('wall.update');
    Route::delete('/mural/{announcement}', [MuralController::class, 'destroy'])->name('wall.destroy');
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

Route::middleware(['auth', PrivateResponse::class, PortalRole::class.':Admin|Administrador'])->group(function () {
    Route::resource('users', App\Http\Controllers\UserController::class)->except('show');
});

require __DIR__.'/auth.php';

Route::get('/mural/{announcement}', [MuralController::class, 'show'])->whereNumber('announcement')->middleware(['auth', PrivateResponse::class])->name('wall.show');
