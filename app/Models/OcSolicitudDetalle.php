<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OcSolicitudDetalle extends Model
{
    protected $table = 'oc_solicitud_detalle';
    use SoftDeletes;

    protected $fillable = ['productos_id', 'oc_solicitud_id', 'cantidad', 'producto_nombre', 'descripcion_adicional'];

    public function productos() {
        return $this->belongsTo(\App\producto::class, 'productos_id', 'id');
    }

    public function solicitudes() {
        return $this->belongsTo(\App\User::class, 'oc_solicitud_id', 'id');
    }

    public function ordenes_detalle() {
        return $this->hasOne(\App\Models\OcDetalle::class, 'oc_solicitud_detalle_id', 'id');
    }
}
