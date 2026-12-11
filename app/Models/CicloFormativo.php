<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CicloFormativo extends Model
{
    protected $fillable = ['familia_profesional_id', 'nombre', 'codigo', 'grado', 'descripcion'];
}
