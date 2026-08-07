<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear Roles
        Role::create(['name' => 'Administrador']);
        Role::create(['name' => 'Lider']);
        Role::create(['name' => 'Miembro']);

        // Aquí podrías crear permisos también, por ejemplo:
        // Permission::create(['name' => 'gestionar usuarios']);
        // Permission::create(['name' => 'gestionar contenido']);
    }
}
