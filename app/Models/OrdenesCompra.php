<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdenesCompra extends Model
{
    protected $table = 'ordenes_compras';
    public $timestamps = false;

    protected $fillable = ['fecha_oc', 'usuarios_id', 'mantenedor_proveedores_id', 'oc_condiciones_id', 'estado_oc', 'url_oc', 'observaciones', 'neto', 'descuento', 'iva', 'total'];
}
