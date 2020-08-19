<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class factura extends Model
{
    protected $table = 'facturas';

    public $timestamps = false;

    protected $fillable = [
        'Rut', 'Grupo', 'TipoFactura', 'EstatusFacturacion','DocumentoIdBsale', 'NumeroDocumento', 'UrlPdfBsale', 'informedSiiBsale','responseMsgSiiBsale', 'FechaFacturacion', 'HoraFacturacion', 'TipoDocumento','FechaVencimiento', 'IVA', 'NumeroOC', 'FechaOC','Referencia',
    ];

    const CREATED_AT = 'create_at';





}
