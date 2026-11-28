<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Member;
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
            ->orderByRaw("CASE name WHEN 'Admin' THEN 0 WHEN 'Líder' THEN 1 ELSE 2 END")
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
        if (! in_array($user->email, config('ibrsp.directory_hidden_emails', []), true)) {
            $matches = Member::whereNull('user_id')->where('name', $user->name)->where('email', $user->email)->get();
            if ($matches->count() === 1) { $matches->first()->update(['user_id' => $user->id]); }
            else { Member::create(['user_id' => $user->id, 'name' => $user->name, 'email' => $user->email]); }
        }

        return redirect()->route('users.index')->with('status', 'Usuário criado com sucesso.');
    }

    public function edit(User $user): View
    {
        $roles = Role::query()
            ->where('guard_name', 'web')
            ->whereIn('name', self::ASSIGNABLE_ROLES)
            ->orderByRaw("CASE name WHEN 'Admin' THEN 0 WHEN 'Líder' THEN 1 ELSE 2 END")
            ->get();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        // SUPER CRÍTICO: Proteger al superadministrador
        if ($user->isAdministratorAccount() && $request->role !== 'Admin' && User::administrators()->count() <= 1) {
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
        Member::where('user_id', $user->id)->update(['name' => $user->name, 'email' => $user->email]);

        return redirect()->route('users.index')->with('status', 'Usuário atualizado com sucesso.');
    }

    public function destroy(User $user): RedirectResponse
    {
        // SUPER CRÍTICO: Proteger al superadministrador de ser eliminado
        if ($user->id === auth()->id() || ($user->isAdministratorAccount() && User::administrators()->count() <= 1)) {
            abort(403, 'Ação não permitida. Este é o Superadministrador do sistema.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('status', 'Usuário excluído com sucesso.');
    }
}
