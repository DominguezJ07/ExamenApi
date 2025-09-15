<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cities extends Model
{
    /** @use HasFactory<\Database\Factories\CitiesFactory> */
    use HasFactory;

    protected $fillable = [
        'Nombre','departments_id'
        
    ];

    public function departaments () {
        return $this->belongsTo(departments::class);

    }
    public function graduates () {
        return $this->hasMany(graduates::class);
    }

}
