<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\cities;


class CitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Cities::insert(

            [['Nombre'=>'popayan','departments_id'=>1],
        ['Nombre'=>'Medellin', 'departments_id'=>2],
        ['Nombre'=>'Cali', 'departments_id'=>3],
        ]
            
       );
    }
}