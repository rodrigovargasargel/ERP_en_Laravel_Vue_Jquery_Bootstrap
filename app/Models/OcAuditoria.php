<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OcAuditoria extends Model
{
	 protected $table = 'oc_auditoria';
    public $timestamps = false;

    protected $fillable = ['usuarios_id', 'ordenes_compras_id', 'oc_solicitud_id', 'evento', 'observaciones', 'ip_origen'];
    //
}
