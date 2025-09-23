<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dog extends Model
{
    protected $fillable = ['nombre'];
    protected $table = 'dogs';
    
    // Si quieres mostrar los timestamps
    public $timestamps = true;
}
