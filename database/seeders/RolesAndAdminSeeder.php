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

        $user = User::updateOrCreate(
            ['email' => 'a.carlosgil.a@gmail.com'],
            [
                'name' => 'Carlos Gil',
                'password' => Hash::make('Ibrsp.2129'),
            ],
        );

        $user->assignRole('Admin');
    }
}
