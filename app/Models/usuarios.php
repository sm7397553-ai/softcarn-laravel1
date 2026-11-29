<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class usuarios extends Model
{
protected $table = 'usuario';    // Nombre exacto de la tabla en MySQL:
protected $fillable = ['id_usuario', 'documento', 'nombres', 'email', 'password', 'rol', 'estado', 'remember_token', 'fecha_creacion'];  // Campos que se pueden asignar con create().
}
