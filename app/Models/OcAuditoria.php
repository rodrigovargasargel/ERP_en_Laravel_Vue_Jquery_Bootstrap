<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OcAuditoria extends Model
{
	protected $table = 'oc_auditoria';
   // public $timestamps = false;

    protected $fillable = ['usuarios_id', 'ordenes_compras_id', 'oc_solicitud_id', 'evento', 'observaciones', 'ip_origen', 'created_at'];
    //

    public function usuario() {
        return $this->belongsTo(\App\User::class, 'usuarios_id')->with('area');
    }

    public function solicitudes() {
        return $this->belongsTo(OcSolicitud::class, 'oc_solicitud_id', 'id');
    }

    public function ordenes_compras() {
        return $this->belongsTo(OrdenesCompra::class, 'ordenes_compras_id', 'id');
    }

}
