<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    // Campos que permitimos llenar desde el formulario
    protected $fillable = ['nombre', 'descripcion', 'precio'];
}
