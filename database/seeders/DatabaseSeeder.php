<?php

namespace Database\Seeders;


// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\companies;
use App\Models\knowledge_areas;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       $this->call([
       CountriesSeeder::class,
       DepartmentsSeeder::class,
       CitiesSeeder::class,
       CompaniesSeeder::class,
       GraduatesSeeder::class,
       CompanyGraduatesSeeder::class,
       KnowledgeAreasSeeder::class,
       
       
    ]);
    }
}
