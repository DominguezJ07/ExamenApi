<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\graduates;


class GraduatesSeeder extends Seeder
{
    public function run(): void
    {
                graduates::insert([
            [
                'nombre' => 'Juan Pérez',
                'Fechanacimiento' => '1995-06-15',
                'telefono' => '3001234567',
                'direccion' => 'Calle 123 #45-67',
                'correo' => 'juanperez@example.com',
                'nombreLK' => 'Juan Pérez',
                'nombrefb' => 'Juan P.',
                'linkFB' => 'https://facebook.com/juanperez',
                'twitter' => '@juanperez',
                'fechafinpregrado' => '2020-11-30',
                'modalidadgrado' => 'Presencial',
                'cities_id' => 1,
            ],
            
            ],
        );
    }
}