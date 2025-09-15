<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class graduates extends Model
{
    /** @use HasFactory<\Database\Factories\GraduatesFactory> */
    use HasFactory;

     protected $fillable = ['nombre','Fechanacimiento','telefono','direccion','correo','nombreLK','nombrefb','linkFB','twitter','fechafinpregrado','modalidadgrado', 'cities_id'];
     public function academic_titles ()
    {
        return $this->belongsToMany(academic_titles::class);
    }    
    public function cities () {
        return $this->belongsTo(cities::class);
    }   
    public function companies () {
        return $this->belongsToMany(companies::class);
    }
      public function knowledge_areas (){
        return $this->belongsToMany(knowledge_areas::class);
    }
   
    }
