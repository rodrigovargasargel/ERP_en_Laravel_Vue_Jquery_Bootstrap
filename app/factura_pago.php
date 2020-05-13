<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class factura_pago extends Model
{
    protected $table = 'facturas_pagos';
    public $timestamps = false;

    public function factura()    {

        return $this->belongsTo(factura::class,'FacturaId', 'Id');
    }

    public function getIdUsuarioSessionAttribute($value)
    {
        $usuario= User::where('id', $value)->first();
        return $usuario->nombre;

    }

    public function usuario(){
        return $this->belongsTo(User::class,'IdUsuarioSession', 'id');

}

    public function tipo_pago(){
        return $this->belongsTo(mantenedor_tipo_pago::class,'TipoPago', 'id');

    }


}
