<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClientesSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clientes = [
            [
                'nombre' => 'Noviseada Thalassa',
                'email' => 'thalassa@novigrad.com',
                'telefono' => '555-0001',
                'direccion' => 'Pasaje del Infierno, Novigrad',
            ],
            [
                'nombre' => 'Segismundo Dijkstra',
                'email' => 'dijkstra@inteligencia.com',
                'telefono' => '555-0002',
                'direccion' => 'Mansión de Novigrad, Novigrad',
            ],
            [
                'nombre' => 'Keira Metz',
                'email' => 'keira@arcanorum.com',
                'telefono' => '555-0003',
                'direccion' => 'Torre de los Arcanistas, Oxenfurt',
            ],
            [
                'nombre' => 'La Baronesa de Oxenfurt',
                'email' => 'baronesa@oxenfurt.com',
                'telefono' => '555-0004',
                'direccion' => 'Castillo de Oxenfurt, Oxenfurt',
            ],
            [
                'nombre' => 'Avallac\'h',
                'email' => 'avallach@eldritchos.com',
                'telefono' => '555-0005',
                'direccion' => 'Torre de Proporcionador, Otro Mundo',
            ],
            [
                'nombre' => 'Whoreson Junior',
                'email' => 'whoreson@criminales.com',
                'telefono' => '555-0006',
                'direccion' => 'Muelles de Novigrad, Novigrad',
            ],
            [
                'nombre' => 'Sile de Tansarville',
                'email' => 'sile@orden.com',
                'telefono' => '555-0007',
                'direccion' => 'Fortaleza de la Orden, Nilfgaard',
            ],
            [
                'nombre' => 'El Barón Rojo de Oxenfurt',
                'email' => 'baronrojo@comercio.com',
                'telefono' => '555-0008',
                'direccion' => 'Taberna de la Estatua, Oxenfurt',
            ],
            [
                'nombre' => 'Priscilla',
                'email' => 'priscilla@actuaciones.com',
                'telefono' => '555-0009',
                'direccion' => 'Teatro de Novigrad, Novigrad',
            ],
            [
                'nombre' => 'Philipa Eilhart',
                'email' => 'philipa@magia.com',
                'telefono' => '555-0010',
                'direccion' => 'Academia de Magia, Novigrad',
            ],
        ];

        foreach ($clientes as $cliente) {
            Cliente::create($cliente);
        }
    }
}
