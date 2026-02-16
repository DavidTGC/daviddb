<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
        app()['cache']->forget('spatie.permission.cache');

        // Crear permisos para todas las entidades
        $entidades = ['cliente', 'producto', 'proveedor', 'empleado', 'categoria'];
        $acciones = ['crear', 'editar', 'ver', 'eliminar'];

        foreach ($entidades as $entidad) {
            foreach ($acciones as $accion) {
                Permission::findOrCreate("{$accion}_{$entidad}s");
            }
        }

        // Crear rol Admin con todos los permisos
        $admin = Role::findOrCreate('Admin');
        $admin->givePermissionTo(Permission::all());

        // Crear rol Usuario con permisos limitados
        $usuario = Role::findOrCreate('Usuario');
        foreach ($entidades as $entidad) {
            $usuario->givePermissionTo("crear_{$entidad}s");
            $usuario->givePermissionTo("editar_{$entidad}s");
            $usuario->givePermissionTo("ver_{$entidad}s");
        }
    }
}
