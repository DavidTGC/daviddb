<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriasSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            [
                'nombre' => 'Espadas y Armas',
                'descripcion' => 'Armas de acero y hierro forjadas en las mejores herrería de los Reinos del Norte',
            ],
            [
                'nombre' => 'Pociones y Elixires',
                'descripcion' => 'Bebedizos alquímicos y pociones mágicas para mejorar habilidades de combate',
            ],
            [
                'nombre' => 'Armaduras y Equipo',
                'descripcion' => 'Protecciones de cuero y acero, equipamiento de batalla de los Cazarrecompensas',
            ],
            [
                'nombre' => 'Ingredientes Alquímicos',
                'descripcion' => 'Componentes raros para la preparación de bombas y pociones de brujería',
            ],
            [
                'nombre' => 'Libros y Pergaminos',
                'descripcion' => 'Tratados de bestiario y conocimiento antiguo de criaturas del mundo',
            ],
            [
                'nombre' => 'Runas y Símbolos',
                'descripcion' => 'Runas de poder para encantamientos y magia de bruja',
            ],
        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }
    }
}
