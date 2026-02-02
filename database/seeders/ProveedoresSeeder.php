<?php

namespace Database\Seeders;

use App\Models\Proveedor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProveedoresSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $proveedores = [
            [
                'nombre_empresa' => 'Herrería de Novigrad',
                'contacto_nombre' => 'Yanneck',
                'email' => 'yanneck@herreriaNovigrad.com',
            ],
            [
                'nombre_empresa' => 'Alquimistas de Oxenfurt',
                'contacto_nombre' => 'Profesor Moreau',
                'email' => 'moreau@alquimiaOxenfurt.com',
            ],
            [
                'nombre_empresa' => 'Tienda de Armaduras Temeria',
                'contacto_nombre' => 'Jorgensen',
                'email' => 'jorgensen@armaduraTemeria.com',
            ],
            [
                'nombre_empresa' => 'Comerciantes de Cruce de Coronas',
                'contacto_nombre' => 'Eyvind',
                'email' => 'eyvind@cruceCrbonas.com',
            ],
            [
                'nombre_empresa' => 'Cazadores de Bestiario',
                'contacto_nombre' => 'Lambert',
                'email' => 'lambert@cazadoresBestiario.com',
            ],
            [
                'nombre_empresa' => 'Tienda de Artefactos Antiguos',
                'contacto_nombre' => 'Roche',
                'email' => 'roche@artefactosAntiguos.com',
            ],
        ];

        foreach ($proveedores as $proveedor) {
            Proveedor::create($proveedor);
        }
    }
}
