<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class academic_titles extends Model
{
    /** @use HasFactory<\Database\Factories\AcademicTitlesFactory> */
    use HasFactory;

    
    // ASIGNACIÓN MASIVA 
    protected $fillable = [
        'nombre'
    ];

    public function graduates (){
    return $this->belongsToMany(graduates::class);
    }
    
  
    }


