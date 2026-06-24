<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Autorizacion extends Model
{
    // Campos que permitimos llenar
    protected $fillable = ['paciente', 'servicio_id', 'estado'];

    public function servicio() {
        return $this->belongsTo(Servicio::class);
    }
}
