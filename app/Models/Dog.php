<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dog extends Model
{
    protected $fillable = ['nombre'];
protected $visible = ['id', 'nombre', 'created_at', 'updated_at'];
public $timestamps = false;

}