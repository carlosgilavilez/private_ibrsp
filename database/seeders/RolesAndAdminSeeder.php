<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndAdminSeeder extends Seeder
{
    /**
     * Seed the application roles and primary administrator account.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (['Admin', 'Líder', 'Membro'] as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
        }

        $email = config('ibrsp.admin_email');
        $password = config('ibrsp.admin_password');
        if (! $email || ! $password) {
            return;
        }

        // Executar novamente não redefine a senha de uma conta existente.
        $user = User::firstOrCreate(['email' => $email], [
            'name' => 'Administrador IBRSP',
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $user->assignRole('Admin');
    }
}
