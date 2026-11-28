<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Support\MemberPortraits;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MembroController extends Controller
{
    public function create(): View
    {
        return view('membros.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'lowercase', 'email', 'max:255'],
            'telefone' => ['nullable', 'string', 'max:255'],
            'aniversario' => ['nullable', 'string', 'max:255'],
            'endereco' => ['nullable', 'string', 'max:255'],
            'profissao' => ['nullable', 'string', 'max:255'],
            'filhos' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('membros', 'local');
            abort_unless($path, 500, 'Não foi possível salvar a foto.');
            $data['foto'] = basename($path);
        }
        Member::create($data);
        return redirect()->route('membros.index')->with('status', 'Membro adicionado ao diretório.');
    }

    /**
     * Muestra una lista paginada de los miembros activos, con funcionalidad de búsqueda.
     */
    public function index(Request $request, MemberPortraits $portraits): View
    {
        // $search = trim((string) $request->query('search'));

        // Simplificando la consulta por ahora, la búsqueda se puede refinar más tarde si es necesario.
        $search = trim((string) $request->query('search'));
        $membros = Member::directory()
            ->when($search, fn ($q) => $q->where('name', 'like', '%'.$search.'%'))
            ->orderBy('name')
            ->paginate(40)->withQueryString();

        // La vista original no tenía búsqueda, así que la eliminamos por ahora para que coincida.
        // Si se necesita búsqueda, el código anterior es un buen punto de partida.
        // La paginación también se elimina para que coincida con la vista original que usa un @foreach simple.
        // ->paginate(15)
        // ->withQueryString();

        $portraitStyles = $portraits->styles();

        return view('membros.index', compact('membros', 'search', 'portraitStyles'));
    }

    /**
     * Muestra una lista de los miembros excluidos (borrado lógico).
     */
    public function excluidos(): View
    {
        $membros = Member::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
        return view('membros.excluidos', compact('membros'));
    }

    /**
     * Muestra el formulario para editar un miembro.
     */
    public function edit(Member $membro): View
    {
        return view('membros.edit', compact('membro'));
    }

    /**
     * Actualiza la información de un miembro.
     */
    public function update(Request $request, Member $membro): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'lowercase', 'email', 'max:255'],
            'telefone' => ['nullable', 'string', 'max:255'],
            'aniversario' => ['nullable', 'string', 'max:255'],
            'endereco' => ['nullable', 'string', 'max:255'],
            'profissao' => ['nullable', 'string', 'max:255'],
            'filhos' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            // Opcional: Eliminar la foto anterior para evitar archivos huérfanos
            if ($membro->foto) {
                // Manter a foto anterior até a nova gravação terminar.
            }

            $filename = $membro->id . '_' . time() . '.' . $request->file('foto')->getClientOriginalExtension();
            $path = $request->file('foto')->storeAs('membros', $filename, 'local');
            abort_unless($path, 500, 'Não foi possível salvar a foto.');

            // Añadir el nombre del archivo a los datos validados para guardarlo
            $validatedData['foto'] = $filename;
        }

        $membro->fill($validatedData);
        $membro->save();

        // La redirección ahora va al index con un mensaje de éxito global.
        return redirect()->route('membros.index')->with('success', 'Dados do membro atualizados com sucesso!');
    }

    /**
     * Realiza el borrado lógico de un miembro y guarda el motivo.
     */
    public function exclude(Request $request, Member $membro): RedirectResponse
    {
        abort_if($membro->isAdministrator(), 403, 'Administradores devem ser geridos em Usuários.');
        abort_if($membro->user_id === $request->user()->id, 403);
        $validated = $request->validate([
            'motivo_exclusao' => 'required|string|max:255',
        ]);

        $membro->motivo_exclusao = $validated['motivo_exclusao'];
        $membro->save();

        $membro->delete(); // Soft delete

        return redirect()->route('membros.index')->with('status', 'Membro excluído com sucesso.');
    }

    /**
     * Restaura un miembro que fue borrado lógicamente.
     * El Route Model Binding con {user:withTrashed} en web.php se encarga de encontrarlo.
     */
    public function restore(Member $membro): RedirectResponse
    {
        $membro->restore();
        $membro->motivo_exclusao = null;
        $membro->save();

        return redirect()->route('membros.excluidos')->with('status', 'Membro restaurado com sucesso.');
    }

    /**
     * Elimina permanentemente a un miembro de la base de datos.
     * El Route Model Binding con {user:withTrashed} en web.php se encarga de encontrarlo.
     */
    public function toggleView(): RedirectResponse
    {
        session()->put('view_as_member', !session('view_as_member', false));
        return back();
    }

    public function photo(Member $membro)
    {
        abort_unless($membro->foto, 404);
        $path = 'membros/'.basename($membro->foto);
        abort_unless(Storage::disk('local')->exists($path), 404);
        return response()->file(Storage::disk('local')->path($path), [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
