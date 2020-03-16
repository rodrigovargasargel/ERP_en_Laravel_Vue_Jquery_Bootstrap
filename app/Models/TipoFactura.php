<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoFactura extends Model
{
    protected $table = 'mantenedor_tipo_factura';
    public $timestamps = false;


    protected $fillable = ['codigo', 'descripcion', 'tipo_facturacion', 'tipo_documento']; 

    public function servicios(){
        return $this->hasMany(Servicio::class, 'IdServicio');
    }

    public function tipos_facturacion(){
        return $this->belongTo(TipoFacturacion::class, 'tipo_facturacion');
    }

    
}