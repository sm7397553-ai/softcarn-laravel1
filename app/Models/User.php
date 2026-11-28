<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'usuario';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;

    protected $fillable = ['documento', 'nombres', 'email', 'password', 'rol', 'estado'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed', 'fecha_creacion' => 'datetime'];

    public function esAdministrador(): bool
    {
        return $this->rol === 'administrador';
    }

    public function ventas()
    {
        return $this->hasMany(Venta::class, 'id_usuario', 'id_usuario');
    }

    public function movimientos()
    {
        return $this->hasMany(Inventario::class, 'id_usuario', 'id_usuario');
    }
}
