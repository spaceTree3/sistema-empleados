<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $fillable =['numero_documento', 'nombres_apellidos','telefono'];
}
