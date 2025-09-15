<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;
use App\Models\countries;


class CountriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            Countries::insert([
            ['Nombre'=>'Peru'],
            ['Nombre'=>'chile'],
            ['Nombre'=>'Colombia'],
            ['Nombre'=>'Argentina'],
            ['Nombre'=>'Venezuela']
        ]);
    }
}