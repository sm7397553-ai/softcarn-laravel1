<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'producto';
    protected $primaryKey = 'id_producto';
    public $timestamps = false;
    protected $fillable = ['id_categoria', 'id_tipo_medida', 'nombre', 'precio', 'stock_actual'];
    protected $casts = ['precio' => 'decimal:2', 'stock_actual' => 'decimal:3'];

    public function categoria()
    {
        return $this->belongsTo(CategoriaProducto::class, 'id_categoria', 'id_categoria');
    }

    public function tipoMedida()
    {
        return $this->belongsTo(TipoMedida::class, 'id_tipo_medida', 'id_tipo_medida');
    }

    public function movimientos()
    {
        return $this->hasMany(Inventario::class, 'id_producto', 'id_producto');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'id_producto', 'id_producto');
    }
}
