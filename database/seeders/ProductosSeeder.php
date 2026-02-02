<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductosSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productos = [
            ['nombre' => 'Espada de Acero - Lamento', 'precio' => 850.00, 'stock' => 5],
            ['nombre' => 'Espada de Plata - Meteórica', 'precio' => 950.00, 'stock' => 3],
            ['nombre' => 'Poción de Poder', 'precio' => 120.00, 'stock' => 25],
            ['nombre' => 'Poción de Vitalidad', 'precio' => 100.00, 'stock' => 30],
            ['nombre' => 'Armadura de Cuero Endurecido', 'precio' => 450.00, 'stock' => 7],
            ['nombre' => 'Peto de Acero Bruñido', 'precio' => 600.00, 'stock' => 4],
            ['nombre' => 'Polvo de Polvo de Roca', 'precio' => 45.00, 'stock' => 50],
            ['nombre' => 'Escamas de Gueule', 'precio' => 95.00, 'stock' => 20],
            ['nombre' => 'Bestiario - Criaturas del Norte', 'precio' => 80.00, 'stock' => 12],
            ['nombre' => 'Grimorio de Encantamientos', 'precio' => 150.00, 'stock' => 8],
            ['nombre' => 'Runa de Poder Mayor', 'precio' => 200.00, 'stock' => 6],
            ['nombre' => 'Runa de Protección', 'precio' => 100.00, 'stock' => 15],
            ['nombre' => 'Bomba de Fuego', 'precio' => 75.00, 'stock' => 18],
            ['nombre' => 'Bomba de Estupor', 'precio' => 65.00, 'stock' => 22],
            ['nombre' => 'Ungüento de Cicatrización', 'precio' => 55.00, 'stock' => 35],
            ['nombre' => 'Elixir de Resistencia', 'precio' => 140.00, 'stock' => 14],
        ];

        foreach ($productos as $producto) {
            Producto::create($producto);
        }
    }
}
