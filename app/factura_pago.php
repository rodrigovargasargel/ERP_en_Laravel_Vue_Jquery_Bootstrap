<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class factura_pago extends Model
{
    protected $table = 'facturas_pagos';
    public $timestamps = false;
    use SoftDeletes;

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

   public function getNombreUsuarioAttribute(){


        $usuario2=$this->IdUsuarioSession;
       return $usuario2;


    }

    public function tipo_pago(){
        return $this->belongsTo(mantenedor_tipo_pago::class,'TipoPago', 'id');

    }

    public function getNombrePagoAttribute(){

       $tipo_pago= mantenedor_tipo_pago::query()->where('id', $this->TipoPago)->first();
     //  dd($tipo_pago);
       return $tipo_pago->nombre;

        //$nusuario= User::query()->where('id', $this->IdUsuarioSession)->first();
        //return $nusuario->usuario;

    }




}
