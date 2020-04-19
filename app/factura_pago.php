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
}
