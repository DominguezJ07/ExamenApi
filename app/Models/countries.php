<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class countries extends Model
{
    /** @use HasFactory<\Database\Factories\CountriesFactory> */
    use HasFactory;
    protected $fillable = [
        'Nombre'];

        public function departaments (){
            return $this->hasMany(departments::class);
        }
    
}