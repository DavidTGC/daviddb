<?php

namespace Database\Seeders;

use App\Models\Empleado;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmpleadosSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $empleados = [
            [
                'nombre' => 'Geralt de Rivia',
                'puesto' => 'Gerente General de Cazarrecompensas',
                'salario' => 5000.00,
            ],
            [
                'nombre' => 'Yennefer de Vengerberg',
                'puesto' => 'Directora de Alquimia',
                'salario' => 4500.00,
            ],
            [
                'nombre' => 'Triss Merigold',
                'puesto' => 'Jefa de Encantamientos',
                'salario' => 4200.00,
            ],
            [
                'nombre' => 'Dandelion',
                'puesto' => 'Encargado de Relaciones Públicas',
                'salario' => 2000.00,
            ],
            [
                'nombre' => 'Zoltan Chivay',
                'puesto' => 'Maestro Herrador',
                'salario' => 3500.00,
            ],
            [
                'nombre' => 'Vesemira',
                'puesto' => 'Entrenadora de Combate',
                'salario' => 4000.00,
            ],
            [
                'nombre' => 'Ciri',
                'puesto' => 'Asistente de Misiones Especiales',
                'salario' => 2800.00,
            ],
            [
                'nombre' => 'Emhyr var Emreis',
                'puesto' => 'Asesor Estratégico',
                'salario' => 3800.00,
            ],
        ];

        foreach ($empleados as $empleado) {
            Empleado::create($empleado);
        }
    }
}
