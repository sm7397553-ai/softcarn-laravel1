<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    protected $table = 'inventario';
    protected $primaryKey = 'id_inventario';
    public $timestamps = false;
    protected $fillable = ['id_producto', 'id_usuario', 'tipo_movimiento', 'cantidad',
        'fecha_movimiento', 'fecha_vencimiento', 'observacion'];
    protected $casts = [
        'cantidad' => 'decimal:3',
        'fecha_movimiento' => 'datetime',
        'fecha_vencimiento' => 'date',
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }
}
