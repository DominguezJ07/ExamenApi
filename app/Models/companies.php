<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class companies extends Model
{
    /** @use HasFactory<\Database\Factories\CompaniesFactory> */
    use HasFactory;
    protected $fillable = ['nombre'];

    public function graduates (){
        return $this->belongsToMany(graduates::class);
    }
   
}