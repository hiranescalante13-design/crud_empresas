<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    use HasFactory;

    // Nombre de la tabla (opcional, Laravel lo deduce, pero lo ponemos para mayor claridad)
    protected $table = 'empresas';

    // Campos que se pueden asignar de manera masiva (mass assignment)
    protected $fillable = [
        'nombre_empresa',
        'numero_empleados',
        'ubicacion',
    ];
}
