<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OcDetalle extends Model
{
	use SoftDeletes;
    protected $table = 'oc_detalle';

    protected $fillable = ['ordenes_compras_id', 'oc_solicitud_detalle_id','productos_id', 'cantidad', 'producto_nombre', 'descripcion_adicional','precio_unit', 'descuento_porc', 'descuento_valor', 'total'];

    public function productos() {
        return $this->belongsTo(\App\producto::class, 'productos_id', 'id');
    }

    public function ordenes_compras() {
        return $this->belongsTo(OrdenesCompra::class, 'ordenes_compras_id', 'id');
    }

    public function oc_solicitud_detalle() {
        return $this->belongsTo(OcSolicitudDetalle::class, 'oc_solicitud_detalle_id', 'id');
    }
}
