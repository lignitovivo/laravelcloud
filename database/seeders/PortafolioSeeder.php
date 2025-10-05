<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PortafolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
{
    \App\Models\portafolio::create([
        'titulo' => 'Publicidad 1',
        'categoria' => 'Branding',
        'descripcion' => 'Ejemplo de proyecto de publicidad gráfica',
        'imagen' => 'publicidades/publi1.jpg',
    ]);
}

}
