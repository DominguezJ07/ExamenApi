<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company_graduates extends Model
{
    /** @use HasFactory<\Database\Factories\AcademicTitlesFactory> */
    use HasFactory;

    
    // ASIGNACIÓN MASIVA 
    protected $fillable = [
        'esactual', 'areaEmpresa', 'graduates_id', 'companies_id'
    ];
}