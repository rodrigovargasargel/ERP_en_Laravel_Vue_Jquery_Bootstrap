<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class factura extends Model
{
    protected $table = 'facturas';

    protected $fillable = [
        'Rut', 'Grupo', 'TipoFactura', 'EstatusFacturacion','DocumentoIdBsale', 'NumeroDocumento', 'UrlPdfBsale', 'informedSiiBsale','responseMsgSiiBsale', 'FechaFacturacion', 'HoraFacturacion', 'TipoDocumento','FechaVencimiento', 'IVA', 'NumeroOC', 'FechaOC','Referencia',
    ];

    public function nota_venta(){
        return  $this->hasOne('App\nota_de_venta', 'factura_id','Id');
    }
}
