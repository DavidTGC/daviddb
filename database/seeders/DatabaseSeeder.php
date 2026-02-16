<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Ejecutar seeder de roles y permisos primero
        $this->call([
            RolesAndPermissionsSeeder::class,
        ]);

        // Usuario de administrador
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('Admin');

        // Usuario de prueba
        $usuario = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);
        $usuario->assignRole('Usuario');

        // Ejecutar seeders de The Witcher 3
        $this->call([
            CategoriasSeeder::class,
            ProductosSeeder::class,
            ProveedoresSeeder::class,
            EmpleadosSeeder::class,
            ClientesSeeder::class,
        ]);
    }
}
