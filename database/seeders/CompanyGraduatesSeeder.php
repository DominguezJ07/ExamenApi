<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company_graduates;

class CompanyGraduatesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company_graduates::insert([
        ['esactual'=>'Hola', 'areaEmpresa'=>'ventas', 'graduates_id'=>1, 'companies_id'=>2],
        ['esactual'=>'pollo', 'areaEmpresa'=>'finanzas', 'graduates_id'=>1, 'companies_id'=>1],
        ]);
    }
}
