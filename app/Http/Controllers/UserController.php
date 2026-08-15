<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    private const ASSIGNABLE_ROLES = ['Admin', 'Líder', 'Membro'];

    public function index(): View
    {
        $users = User::query()
            ->with('roles')
            ->orderBy('name')
            ->paginate(15);

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        $roles = Role::query()
            ->where('guard_name', 'web')
            ->whereIn('name', self::ASSIGNABLE_ROLES)
            ->orderByRaw("FIELD(name, 'Admin', 'Líder', 'Membro')")
            ->get();

        return view('users.create', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', Rule::in(self::ASSIGNABLE_ROLES)],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->assignRole($validated['role']);

        return redirect()->route('users.index')->with('status', 'Usuário criado com sucesso.');
    }

    public function edit(User $user): View
    {
        $roles = Role::query()
            ->where('guard_name', 'web')
            ->whereIn('name', self::ASSIGNABLE_ROLES)
            ->orderByRaw("FIELD(name, 'Admin', 'Líder', 'Membro')")
            ->get();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        // SUPER CRÍTICO: Proteger al superadministrador
        if ($user->email === 'a.carlosgil.a@gmail.com' && $request->role !== 'Admin') {
            abort(403, 'Ação não permitida. Este é o Superadministrador do sistema.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'role' => ['required', 'string', Rule::in(self::ASSIGNABLE_ROLES)],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        // Actualizar contraseña solo si se proporcionó una nueva
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
            $user->save();
        }

        $user->syncRoles($validated['role']);

        return redirect()->route('users.index')->with('status', 'Usuário atualizado com sucesso.');
    }

    public function destroy(User $user): RedirectResponse
    {
        // SUPER CRÍTICO: Proteger al superadministrador de ser eliminado
        if ($user->email === 'a.carlosgil.a@gmail.com') {
            abort(403, 'Ação não permitida. Este é o Superadministrador do sistema.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('status', 'Usuário excluído com sucesso.');
    }
}
