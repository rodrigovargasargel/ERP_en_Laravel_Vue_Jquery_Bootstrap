<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OcAprobacion extends Model
{
	protected $table = 'oc_aprobaciones';
    public $timestamps = false;

    protected $fillable = ['fecha_aprobacion', 'usuarios_id', 'ordenes_compras_id', 'motivo', 'aprueba'];
    //
}
