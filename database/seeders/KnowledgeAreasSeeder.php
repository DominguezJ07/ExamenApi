<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\knowledge_areas;

class KnowledgeAreasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        knowledge_areas::insert([
            ['Nombre'=>'lorem'],
            ['Nombre'=>'lorem'],
            ['Nombre'=>'lorem'],
            ['Nombre'=>'lorem'],
            ['Nombre'=>'lorem']
        ]);
    }
}
