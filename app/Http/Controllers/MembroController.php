<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MembroController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $membros = User::role('Membro')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('membros.index', compact('membros', 'search'));
    }

    public function edit(User $membro): View
    {
        return view('membros.edit', compact('membro'));
    }

    public function update(Request $request, User $membro): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($membro)],
            'telefone' => ['nullable', 'string', 'max:255'],
            'aniversario' => ['nullable', 'string', 'max:255'],
            'endereco' => ['nullable', 'string', 'max:255'],
        ]);

        $membro->update($validated);

        return redirect()->route('membros.edit', $membro)->with('status', 'member-updated');
    }
}
