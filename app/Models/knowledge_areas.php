<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class knowledge_areas extends Model
{
    /** @use HasFactory<\Database\Factories\KnowledgeAreasFactory> */
    use HasFactory;
    protected $fillable = [
        'Nombre'
        
    ];
    public function graduates (){
        return $this->belongsToMany(graduates::class);
    }
    
}
