<?php

namespace Database\Seeders;


use App\Models\departments;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        departments::insert(

        [['Nombre'=>'popayan','countries_id'=>1],
        ['Nombre'=>'huila', 'countries_id'=>2],
        ['Nombre'=>'choco', 'countries_id'=>3],
        ]
            
       );
    }
}
