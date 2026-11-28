<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoMedida extends Model
{
    protected $table = 'tipo_medida';
    protected $primaryKey = 'id_tipo_medida';
    public $timestamps = false;
    protected $fillable = ['nombre'];

    public function productos()
    {
        return $this->hasMany(Producto::class, 'id_tipo_medida', 'id_tipo_medida');
    }
}
